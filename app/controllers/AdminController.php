<?php
declare(strict_types=1);

final class AdminController
{
    public function __construct(
        private ProductRepository $products,
        private OrderRepository $orders
    ) {
    }

    public function dashboard(): void
    {
        require_admin();

        global $pdo;

        $userCount = (int) $pdo
            ->query('SELECT COUNT(*) FROM users')
            ->fetchColumn();

        render('admin/dashboard', [
            'title' => 'Administration',
            'activeProductCount' => $this->products->countActive(),
            'userCount' => $userCount,
            'orderCounts' => $this->orders->countByStatus(),
            'recentOrders' => $this->orders->allAdmin(5),
        ]);
    }

    public function products(): void
    {
        require_admin();

        $query = text_substr(
            trim((string) ($_GET['q'] ?? '')),
            0,
            120
        );

        render('admin/products', [
            'title' => 'Gestion des produits',
            'products' => $this->products->listAdmin($query),
            'query' => $query,
        ]);
    }

    public function productForm(): void
    {
        require_admin();

        $id = null;

        if (isset($_GET['id'])) {
            $parsedId = filter_var($_GET['id'], FILTER_VALIDATE_INT);

            if ($parsedId === false || $parsedId < 1) {
                $this->notFound();
                return;
            }

            $id = (int) $parsedId;
        }

        if ($id === null) {
            $form = [
                'id' => '',
                'sku' => '',
                'name' => '',
                'description' => '',
                'category' => '',
                'price' => '',
                'image_url' => '',
                'stock' => 0,
                'is_active' => 1,
            ];
        } else {
            $product = $this->products->findForAdmin($id);

            if ($product === null) {
                $this->notFound();
                return;
            }

            $form = $product;
        }

        render('admin/product-form', [
            'title' => $id === null ? 'Ajouter un produit' : 'Modifier un produit',
            'form' => $form,
            'errors' => [],
            'isEditing' => $id !== null,
        ]);
    }

    public function saveProduct(): void
    {
        require_post();
        require_admin();
        verify_csrf();

        $rawId = post_text('id');
        $id = null;
        $errors = [];

        if ($rawId !== '') {
            $parsedId = filter_var($rawId, FILTER_VALIDATE_INT);

            if ($parsedId === false || $parsedId < 1) {
                $errors[] = 'Identifiant de produit invalide.';
            } else {
                $id = (int) $parsedId;
            }
        }

        $form = [
            'id' => $id ?? '',
            'sku' => strtoupper(post_text('sku')),
            'name' => post_text('name'),
            'description' => post_text('description'),
            'category' => post_text('category'),
            'price' => post_text('price'),
            'image_url' => post_text('image_url'),
            'stock' => post_text('stock'),
            'is_active' => post_text('is_active') === '1' ? 1 : 0,
        ];

        if ($id !== null && $this->products->findForAdmin($id) === null) {
            $this->notFound();
            return;
        }

        if (!preg_match('/^[A-Z0-9][A-Z0-9_-]{1,63}$/', $form['sku'])) {
            $errors[] = 'Le SKU doit contenir 2 à 64 caractères : lettres, chiffres, tirets ou underscores.';
        }

        if (
            string_length($form['name']) < 2
            || string_length($form['name']) > 160
        ) {
            $errors[] = 'Le nom doit contenir entre 2 et 160 caractères.';
        }

        if (string_length($form['description']) < 5) {
            $errors[] = 'La description doit contenir au moins 5 caractères.';
        }

        if (
            string_length($form['description']) > 10000
        ) {
            $errors[] = 'La description est trop longue.';
        }

        if (
            string_length($form['category']) < 2
            || string_length($form['category']) > 80
        ) {
            $errors[] = 'La catégorie doit contenir entre 2 et 80 caractères.';
        }

        $price = normalize_price_input($form['price']);

        if ($price === null || decimal_to_cents($price) <= 0) {
            $errors[] = 'Saisissez un prix supérieur à zéro, avec au plus deux décimales.';
        }

        $stock = filter_var($form['stock'], FILTER_VALIDATE_INT);

        if (
            $stock === false
            || $stock < 0
            || $stock > 1000000
        ) {
            $errors[] = 'Le stock doit être un entier compris entre 0 et 1 000 000.';
        }

        $imageUrl = $form['image_url'];

        if ($imageUrl !== '') {
            $scheme = strtolower((string) parse_url($imageUrl, PHP_URL_SCHEME));

            if (
                strlen($imageUrl) > 500
                || !filter_var($imageUrl, FILTER_VALIDATE_URL)
                || $scheme !== 'https'
            ) {
                $errors[] = 'L’image doit être une URL HTTPS valide de 500 caractères maximum.';
            }
        }

        if ($errors !== []) {
            render('admin/product-form', [
                'title' => $id === null ? 'Ajouter un produit' : 'Modifier un produit',
                'form' => $form,
                'errors' => $errors,
                'isEditing' => $id !== null,
            ]);
            return;
        }

        $data = [
            'sku' => $form['sku'],
            'name' => $form['name'],
            'description' => $form['description'],
            'category' => $form['category'],
            'price' => $price,
            'image_url' => $imageUrl,
            'stock' => (int) $stock,
            'is_active' => (int) $form['is_active'],
        ];

        try {
            $this->products->save($data, $id);
            set_flash('success', 'Le produit a été enregistré.');
            redirect_to('admin_products');
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }

            render('admin/product-form', [
                'title' => $id === null ? 'Ajouter un produit' : 'Modifier un produit',
                'form' => $form,
                'errors' => ['Ce SKU est déjà utilisé par un autre produit.'],
                'isEditing' => $id !== null,
            ]);
        }
    }

    public function toggleProduct(): void
    {
        require_post();
        require_admin();
        verify_csrf();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $activeValue = post_text('is_active');

        if (
            $id === false
            || $id === null
            || $id < 1
            || !in_array($activeValue, ['0', '1'], true)
        ) {
            set_flash('error', 'Action produit invalide.');
            redirect_to('admin_products');
        }

        if (!$this->products->setActive((int) $id, $activeValue === '1')) {
            set_flash('error', 'Produit introuvable.');
        } else {
            set_flash(
                'success',
                $activeValue === '1'
                    ? 'Produit réactivé.'
                    : 'Produit archivé.'
            );
        }

        redirect_to('admin_products');
    }

    public function orders(): void
    {
        require_admin();

        render('admin/orders', [
            'title' => 'Gestion des commandes',
            'orders' => $this->orders->allAdmin(100),
        ]);
    }

    public function updateOrder(): void
    {
        require_post();
        require_admin();
        verify_csrf();

        $id = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);
        $status = post_text('status');

        if ($id === false || $id === null || $id < 1) {
            set_flash('error', 'Commande invalide.');
            redirect_to('admin_orders');
        }

        try {
            $this->orders->updateStatus((int) $id, $status);
            set_flash('success', 'Statut de la commande mis à jour.');
        } catch (DomainException $exception) {
            set_flash('error', $exception->getMessage());
        }

        redirect_to('admin_orders');
    }

    private function notFound(): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Élément introuvable']);
    }
}