<?php
declare(strict_types=1);

final class CheckoutController
{
    public function __construct(
        private CartService $cart,
        private OrderRepository $orders
    ) {
    }

    public function show(): void
    {
        require_login('checkout');

        $items = $this->cart->items();

        if ($items === []) {
            set_flash('info', 'Votre panier est vide.');
            redirect_to('catalog');
        }

        $user = current_user();

        render('checkout', [
            'title' => 'Finaliser la commande',
            'items' => $items,
            'subtotalCents' => $this->cart->subtotalCents($items),
            'old' => [
                'name' => $user['name'] ?? '',
                'email' => $user['email'] ?? '',
                'phone' => '',
                'address' => '',
                'city' => '',
                'postal_code' => '',
            ],
            'errors' => [],
        ]);
    }

    public function placeOrder(): void
    {
        require_post();
        require_login('checkout');
        verify_csrf();

        $items = $this->cart->items();

        if ($items === []) {
            set_flash('info', 'Votre panier est vide.');
            redirect_to('catalog');
        }

        $customer = [
            'name' => trim(post_string('name')),
            'email' => strtolower(trim(post_string('email'))),
            'phone' => trim(post_string('phone')),
            'address' => trim(post_string('address')),
            'city' => trim(post_string('city')),
            'postal_code' => trim(post_string('postal_code')),
        ];

        $errors = [];

        if (
            string_length($customer['name']) < 2
            || string_length($customer['name']) > 120
        ) {
            $errors[] = 'Le nom doit contenir entre 2 et 120 caractères.';
        }

        if (
            strlen($customer['email']) > 190
            || !filter_var($customer['email'], FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if (string_length($customer['phone']) > 30) {
            $errors[] = 'Le numéro de téléphone est trop long.';
        }

        if (
            string_length($customer['address']) < 5
            || string_length($customer['address']) > 255
        ) {
            $errors[] = 'Veuillez saisir une adresse de livraison valide.';
        }

        if (
            string_length($customer['city']) < 2
            || string_length($customer['city']) > 120
        ) {
            $errors[] = 'Veuillez saisir une ville valide.';
        }

        if (
            string_length($customer['postal_code']) < 2
            || string_length($customer['postal_code']) > 20
        ) {
            $errors[] = 'Veuillez saisir un code postal valide.';
        }

        if ($errors !== []) {
            render('checkout', [
                'title' => 'Finaliser la commande',
                'items' => $items,
                'subtotalCents' => $this->cart->subtotalCents($items),
                'old' => $customer,
                'errors' => $errors,
            ]);
            return;
        }

        $user = current_user();

        try {
            $orderId = $this->orders->createFromCart(
                (int) $user['id'],
                $customer,
                $this->cart->raw()
            );

            $_SESSION['cart'] = [];
            set_flash(
                'success',
                'Commande #' . $orderId . ' créée. Son statut est « En attente ».'
            );

            redirect_to('orders');
        } catch (DomainException $exception) {
            set_flash('error', $exception->getMessage());
            redirect_to('cart');
        }
    }

    public function orders(): void
    {
        require_login('orders');

        $user = current_user();

        render('orders', [
            'title' => 'Mes commandes',
            'orders' => $this->orders->forUser((int) $user['id']),
        ]);
    }
}