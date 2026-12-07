<?php
declare(strict_types=1);

final class ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function listActive(
        string $query = '',
        ?string $category = null,
        ?int $limit = null
    ): array {
        $where = ['is_active = 1'];
        $parameters = [];

        if ($query !== '') {
            $where[] = '(
                name LIKE :name
                OR description LIKE :description
                OR category LIKE :category_search
                OR sku LIKE :sku
            )';

            $term = '%' . $query . '%';
            $parameters['name'] = $term;
            $parameters['description'] = $term;
            $parameters['category_search'] = $term;
            $parameters['sku'] = $term;
        }

        if ($category !== null && $category !== '') {
            $where[] = 'category = :selected_category';
            $parameters['selected_category'] = $category;
        }

        $sql = 'SELECT id, sku, name, description, category, price,
                       image_url, stock, is_active, created_at
                FROM products
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY created_at DESC, id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(1, min(200, $limit));
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    public function categories(): array
    {
        $statement = $this->pdo->query(
            'SELECT DISTINCT category
             FROM products
             WHERE is_active = 1
             ORDER BY category ASC'
        );

        return array_column($statement->fetchAll(), 'category');
    }

    public function findActive(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, sku, name, description, category, price,
                    image_url, stock, is_active, created_at
             FROM products
             WHERE id = ? AND is_active = 1
             LIMIT 1'
        );

        $statement->execute([$id]);
        $product = $statement->fetch();

        return $product ?: null;
    }

    public function findByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $id): bool => $id > 0
        )));

        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $statement = $this->pdo->prepare(
            'SELECT id, sku, name, description, category, price,
                    image_url, stock, is_active
             FROM products
             WHERE is_active = 1 AND id IN (' . $placeholders . ')'
        );

        $statement->execute($ids);

        $products = [];

        foreach ($statement->fetchAll() as $product) {
            $products[(int) $product['id']] = $product;
        }

        return $products;
    }

    public function listAdmin(string $query = ''): array
    {
        $sql = 'SELECT id, sku, name, description, category, price,
                       image_url, stock, is_active, created_at
                FROM products';
        $parameters = [];

        if ($query !== '') {
            $sql .= ' WHERE (
                name LIKE :name
                OR sku LIKE :sku
                OR category LIKE :category
            )';

            $term = '%' . $query . '%';
            $parameters = [
                'name' => $term,
                'sku' => $term,
                'category' => $term,
            ];
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    public function findForAdmin(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, sku, name, description, category, price,
                    image_url, stock, is_active, created_at
             FROM products
             WHERE id = ?
             LIMIT 1'
        );

        $statement->execute([$id]);
        $product = $statement->fetch();

        return $product ?: null;
    }

    public function save(array $data, ?int $id = null): int
    {
        $parameters = [
            'sku' => $data['sku'],
            'name' => $data['name'],
            'description' => $data['description'],
            'category' => $data['category'],
            'price' => $data['price'],
            'image_url' => $data['image_url'],
            'stock' => (int) $data['stock'],
            'is_active' => (int) $data['is_active'],
        ];

        if ($id === null) {
            $statement = $this->pdo->prepare(
                'INSERT INTO products
                    (sku, name, description, category, price,
                     image_url, stock, is_active)
                 VALUES
                    (:sku, :name, :description, :category, :price,
                     :image_url, :stock, :is_active)'
            );

            $statement->execute($parameters);

            return (int) $this->pdo->lastInsertId();
        }

        $parameters['id'] = $id;

        $statement = $this->pdo->prepare(
            'UPDATE products
             SET sku = :sku,
                 name = :name,
                 description = :description,
                 category = :category,
                 price = :price,
                 image_url = :image_url,
                 stock = :stock,
                 is_active = :is_active
             WHERE id = :id'
        );

        $statement->execute($parameters);

        return $id;
    }

    public function setActive(int $id, bool $active): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE products SET is_active = ? WHERE id = ?'
        );
        $statement->execute([$active ? 1 : 0, $id]);

        return $this->findForAdmin($id) !== null;
    }

    public function countActive(): int
    {
        return (int) $this->pdo
            ->query('SELECT COUNT(*) FROM products WHERE is_active = 1')
            ->fetchColumn();
    }
}