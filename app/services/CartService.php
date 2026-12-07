<?php
declare(strict_types=1);

final class CartService
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function raw(): array
    {
        $stored = $_SESSION['cart'] ?? [];

        if (!is_array($stored)) {
            $_SESSION['cart'] = [];
            return [];
        }

        $cart = [];

        foreach ($stored as $id => $quantity) {
            $id = (int) $id;
            $quantity = is_numeric($quantity) ? (int) $quantity : 0;

            if ($id > 0 && $quantity > 0) {
                $cart[$id] = min(99, $quantity);
            }
        }

        $_SESSION['cart'] = $cart;

        return $cart;
    }

    public function items(): array
    {
        $cart = $this->raw();

        if ($cart === []) {
            return [];
        }

        $products = $this->products->findByIds(array_keys($cart));
        $items = [];
        $cleanCart = [];

        foreach ($cart as $id => $quantity) {
            if (!isset($products[$id])) {
                continue;
            }

            $product = $products[$id];
            $stock = (int) $product['stock'];

            if ($stock <= 0) {
                continue;
            }

            $quantity = min($quantity, $stock, 99);
            $cleanCart[$id] = $quantity;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'line_total_cents' => decimal_to_cents($product['price']) * $quantity,
            ];
        }

        $_SESSION['cart'] = $cleanCart;

        return $items;
    }

    public function subtotalCents(array $items): int
    {
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += (int) $item['line_total_cents'];
        }

        return $subtotal;
    }

    public function add(int $productId, int $quantity): bool
    {
        $product = $this->products->findActive($productId);

        if ($product === null) {
            throw new DomainException('Ce produit est indisponible.');
        }

        $stock = (int) $product['stock'];

        if ($stock <= 0) {
            throw new DomainException('Ce produit est en rupture de stock.');
        }

        $cart = $this->raw();
        $current = (int) ($cart[$productId] ?? 0);
        $limit = min($stock, 99);

        if ($current >= $limit) {
            throw new DomainException('La quantité maximale disponible est déjà dans votre panier.');
        }

        $requested = $current + max(1, $quantity);
        $newQuantity = min($requested, $limit);

        $cart[$productId] = $newQuantity;
        $_SESSION['cart'] = $cart;

        return $newQuantity < $requested;
    }

    public function setQuantity(int $productId, int $quantity): bool
    {
        if ($quantity <= 0) {
            $this->remove($productId);
            return false;
        }

        $product = $this->products->findActive($productId);

        if ($product === null || (int) $product['stock'] <= 0) {
            $this->remove($productId);
            throw new DomainException('Ce produit n’est plus disponible.');
        }

        $limit = min((int) $product['stock'], 99);
        $newQuantity = min($quantity, $limit);

        $cart = $this->raw();
        $cart[$productId] = $newQuantity;
        $_SESSION['cart'] = $cart;

        return $newQuantity < $quantity;
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $_SESSION['cart'] = $cart;
    }
}