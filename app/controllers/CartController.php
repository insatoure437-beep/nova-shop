<?php
declare(strict_types=1);

final class CartController
{
    public function __construct(private CartService $cart)
    {
    }

    public function show(): void
    {
        $items = $this->cart->items();

        render('cart', [
            'title' => 'Mon panier',
            'items' => $items,
            'subtotalCents' => $this->cart->subtotalCents($items),
        ]);
    }

    public function add(): void
    {
        require_post();
        verify_csrf();

        $productId = filter_var(
            $_POST['product_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantity = filter_var(
            $_POST['quantity'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if ($productId === false || $productId === null || $productId < 1) {
            set_flash('error', 'Produit invalide.');
            redirect_to('catalog');
        }

        if ($quantity === false || $quantity < 1) {
            $quantity = 1;
        }

        $quantity = min(99, (int) $quantity);

        try {
            $clamped = $this->cart->add((int) $productId, $quantity);

            set_flash(
                $clamped ? 'warning' : 'success',
                $clamped
                    ? 'La quantité a été limitée au stock disponible.'
                    : 'Produit ajouté au panier.'
            );
        } catch (DomainException $exception) {
            set_flash('error', $exception->getMessage());
        }

        redirect_to('cart');
    }

    public function update(): void
    {
        require_post();
        verify_csrf();

        $productId = filter_var(
            $_POST['product_id'] ?? null,
            FILTER_VALIDATE_INT
        );
        $quantity = filter_var(
            $_POST['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $productId === false
            || $productId === null
            || $productId < 1
            || $quantity === false
            || $quantity === null
        ) {
            set_flash('error', 'Quantité invalide.');
            redirect_to('cart');
        }

        try {
            $clamped = $this->cart->setQuantity(
                (int) $productId,
                (int) $quantity
            );

            set_flash(
                $clamped ? 'warning' : 'success',
                $clamped
                    ? 'La quantité a été limitée au stock disponible.'
                    : 'Votre panier a été mis à jour.'
            );
        } catch (DomainException $exception) {
            set_flash('error', $exception->getMessage());
        }

        redirect_to('cart');
    }

    public function remove(): void
    {
        require_post();
        verify_csrf();

        $productId = filter_var(
            $_POST['product_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($productId === false || $productId === null || $productId < 1) {
            set_flash('error', 'Produit invalide.');
            redirect_to('cart');
        }

        $this->cart->remove((int) $productId);
        set_flash('success', 'Produit retiré du panier.');

        redirect_to('cart');
    }
}