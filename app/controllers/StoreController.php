<?php
declare(strict_types=1);

final class StoreController
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function home(): void
    {
        render('home', [
            'title' => 'Accueil',
            'products' => $this->products->listActive('', null, 8),
        ]);
    }

    public function catalog(): void
    {
        $query = text_substr(
            trim((string) ($_GET['q'] ?? '')),
            0,
            120
        );

        $categories = $this->products->categories();
        $requestedCategory = trim((string) ($_GET['category'] ?? ''));

        if (
            $requestedCategory !== ''
            && !in_array($requestedCategory, $categories, true)
        ) {
            $requestedCategory = '';
        }

        render('catalog', [
            'title' => 'Boutique',
            'products' => $this->products->listActive(
                $query,
                $requestedCategory !== '' ? $requestedCategory : null
            ),
            'categories' => $categories,
            'query' => $query,
            'selectedCategory' => $requestedCategory,
        ]);
    }

    public function product(): void
    {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id < 1) {
            $this->notFound();
            return;
        }

        $product = $this->products->findActive((int) $id);

        if ($product === null) {
            $this->notFound();
            return;
        }

        render('product', [
            'title' => $product['name'],
            'product' => $product,
        ]);
    }

    private function notFound(): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Produit introuvable']);
    }
}