<?php
declare(strict_types=1);

final class OrderRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function createFromCart(
        int $userId,
        array $customer,
        array $cart
    ): int {
        $normalizedCart = [];

        foreach ($cart as $id => $quantity) {
            $id = (int) $id;
            $quantity = (int) $quantity;

            if ($id > 0 && $quantity > 0) {
                if ($quantity > 99) {
                    throw new DomainException('Quantité invalide dans le panier.');
                }

                $normalizedCart[$id] = $quantity;
            }
        }

        if ($normalizedCart === []) {
            throw new DomainException('Votre panier est vide.');
        }

        ksort($normalizedCart, SORT_NUMERIC);

        $this->pdo->beginTransaction();

        try {
            $lockedItems = [];
            $totalCents = 0;

            $productStatement = $this->pdo->prepare(
                'SELECT id, name, price, stock, is_active
                 FROM products
                 WHERE id = ?
                 FOR UPDATE'
            );

            foreach ($normalizedCart as $productId => $quantity) {
                $productStatement->execute([$productId]);
                $product = $productStatement->fetch();

                if (!$product || (int) $product['is_active'] !== 1) {
                    throw new DomainException(
                        'Un produit du panier n’est plus disponible.'
                    );
                }

                if ((int) $product['stock'] < $quantity) {
                    throw new DomainException(
                        'Le stock a changé pour « '
                        . $product['name']
                        . ' ». Vérifiez votre panier.'
                    );
                }

                $priceCents = decimal_to_cents($product['price']);
                $lineTotalCents = $priceCents * $quantity;
                $totalCents += $lineTotalCents;

                $lockedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total_cents' => $lineTotalCents,
                ];
            }

            $orderStatement = $this->pdo->prepare(
                'INSERT INTO orders
                    (user_id, customer_name, customer_email, phone,
                     shipping_address, shipping_city, shipping_postal_code,
                     total, status)
                 VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, "pending")'
            );

            $orderStatement->execute([
                $userId,
                $customer['name'],
                $customer['email'],
                $customer['phone'],
                $customer['address'],
                $customer['city'],
                $customer['postal_code'],
                cents_to_decimal($totalCents),
            ]);

            $orderId = (int) $this->pdo->lastInsertId();

            $decrementStatement = $this->pdo->prepare(
                'UPDATE products
                 SET stock = stock - ?
                 WHERE id = ? AND stock >= ? AND is_active = 1'
            );

            $itemStatement = $this->pdo->prepare(
                'INSERT INTO order_items
                    (order_id, product_id, product_name,
                     unit_price, quantity, line_total)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            foreach ($lockedItems as $item) {
                $product = $item['product'];
                $quantity = (int) $item['quantity'];

                $decrementStatement->execute([
                    $quantity,
                    (int) $product['id'],
                    $quantity,
                ]);

                if ($decrementStatement->rowCount() !== 1) {
                    throw new DomainException(
                        'Le stock a changé. Vérifiez votre panier.'
                    );
                }

                $itemStatement->execute([
                    $orderId,
                    (int) $product['id'],
                    $product['name'],
                    $product['price'],
                    $quantity,
                    cents_to_decimal((int) $item['line_total_cents']),
                ]);
            }

            $this->pdo->commit();

            return $orderId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function forUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, customer_name, customer_email, phone,
                    shipping_address, shipping_city, shipping_postal_code,
                    total, status, created_at
             FROM orders
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC
             LIMIT 50'
        );

        $statement->execute([$userId]);

        return $this->attachItems($statement->fetchAll());
    }

    public function allAdmin(int $limit = 100): array
    {
        $limit = max(1, min(500, $limit));

        $statement = $this->pdo->query(
            'SELECT id, customer_name, customer_email, phone,
                    shipping_address, shipping_city, shipping_postal_code,
                    total, status, created_at
             FROM orders
             ORDER BY created_at DESC, id DESC
             LIMIT ' . $limit
        );

        return $this->attachItems($statement->fetchAll());
    }

    public function itemsForOrder(int $orderId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT product_id, product_name, unit_price, quantity, line_total
             FROM order_items
             WHERE order_id = ?
             ORDER BY id ASC'
        );

        $statement->execute([$orderId]);

        return $statement->fetchAll();
    }

    public function countByStatus(): array
    {
        $counts = [
            'pending' => 0,
            'processing' => 0,
            'shipped' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        $statement = $this->pdo->query(
            'SELECT status, COUNT(*) AS total
             FROM orders
             GROUP BY status'
        );

        foreach ($statement->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    public function updateStatus(int $orderId, string $targetStatus): void
    {
        $this->pdo->beginTransaction();

        try {
            $statement = $this->pdo->prepare(
                'SELECT status FROM orders WHERE id = ? FOR UPDATE'
            );
            $statement->execute([$orderId]);
            $order = $statement->fetch();

            if (!$order) {
                throw new DomainException('Commande introuvable.');
            }

            $currentStatus = (string) $order['status'];

            if ($currentStatus === $targetStatus) {
                $this->pdo->commit();
                return;
            }

            $allowed = order_transition_options($currentStatus);

            if (!in_array($targetStatus, $allowed, true)) {
                throw new DomainException(
                    'Cette transition de statut n’est pas autorisée.'
                );
            }

            if ($targetStatus === 'cancelled') {
                $itemsStatement = $this->pdo->prepare(
                    'SELECT product_id, quantity
                     FROM order_items
                     WHERE order_id = ? AND product_id IS NOT NULL
                     FOR UPDATE'
                );
                $itemsStatement->execute([$orderId]);

                $restoreStatement = $this->pdo->prepare(
                    'UPDATE products SET stock = stock + ? WHERE id = ?'
                );

                foreach ($itemsStatement->fetchAll() as $item) {
                    $restoreStatement->execute([
                        (int) $item['quantity'],
                        (int) $item['product_id'],
                    ]);
                }
            }

            $updateStatement = $this->pdo->prepare(
                'UPDATE orders SET status = ? WHERE id = ?'
            );
            $updateStatement->execute([$targetStatus, $orderId]);

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    private function attachItems(array $orders): array
    {
        foreach ($orders as $index => $order) {
            $orders[$index]['items'] = $this->itemsForOrder((int) $order['id']);
        }

        return $orders;
    }
}