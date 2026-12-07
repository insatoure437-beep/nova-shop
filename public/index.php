<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

$productRepository = new ProductRepository($pdo);
$orderRepository = new OrderRepository($pdo);
$cartService = new CartService($productRepository);

$storeController = new StoreController($productRepository);
$authController = new AuthController();
$cartController = new CartController($cartService);
$checkoutController = new CheckoutController($cartService, $orderRepository);
$adminController = new AdminController($productRepository, $orderRepository);

$route = isset($_GET['route']) && is_string($_GET['route'])
    ? $_GET['route']
    : 'home';

try {
    switch ($route) {
        case 'home':
            $storeController->home();
            break;

        case 'catalog':
            $storeController->catalog();
            break;

        case 'product':
            $storeController->product();
            break;

        case 'cart':
            $cartController->show();
            break;

        case 'cart_add':
            $cartController->add();
            break;

        case 'cart_update':
            $cartController->update();
            break;

        case 'cart_remove':
            $cartController->remove();
            break;

        case 'register':
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                $authController->register();
            } else {
                $authController->registerForm();
            }
            break;

        case 'login':
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                $authController->login();
            } else {
                $authController->loginForm();
            }
            break;

        case 'logout':
            $authController->logout();
            break;

        case 'checkout':
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                $checkoutController->placeOrder();
            } else {
                $checkoutController->show();
            }
            break;

        case 'orders':
            $checkoutController->orders();
            break;

        case 'admin':
            $adminController->dashboard();
            break;

        case 'admin_products':
            $adminController->products();
            break;

        case 'admin_product_form':
            $adminController->productForm();
            break;

        case 'admin_product_save':
            $adminController->saveProduct();
            break;

        case 'admin_product_toggle':
            $adminController->toggleProduct();
            break;

        case 'admin_orders':
            $adminController->orders();
            break;

        case 'admin_order_update':
            $adminController->updateOrder();
            break;

        default:
            http_response_code(404);
            render('errors/404', ['title' => 'Page introuvable']);
    }
} catch (Throwable $exception) {
    error_log((string) $exception);

    if (ob_get_length() !== false) {
        ob_clean();
    }

    http_response_code(500);

    render('errors/500', [
        'title' => 'Erreur serveur',
        'debugMessage' => $config['debug'] ? $exception->getMessage() : null,
    ]);
}