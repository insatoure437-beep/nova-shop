<?php
declare(strict_types=1);

function h(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function string_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    preg_match_all('/./us', $value, $matches);

    return count($matches[0] ?? []);
}

function text_substr(string $value, int $start, int $length): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($value, $start, $length, 'UTF-8');
    }

    return substr($value, $start, $length);
}

function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

function post_text(string $key): string
{
    return trim(post_string($key));
}

function app_base_url(): string
{
    $config = $GLOBALS['config'] ?? [];
    $configured = (string) ($config['base_url'] ?? '');

    if ($configured !== '') {
        return rtrim($configured, '/');
    }

    $script = str_replace(
        '\\',
        '/',
        (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')
    );

    $directory = dirname($script);

    return ($directory === '/' || $directory === '.')
        ? ''
        : rtrim($directory, '/');
}

function url(string $route = 'home', array $params = []): string
{
    $query = array_merge(['route' => $route], $params);

    return app_base_url() . '/index.php?' . http_build_query($query);
}

function asset(string $path): string
{
    return app_base_url() . '/assets/' . ltrim($path, '/');
}

function redirect_to(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

function render(string $view, array $data = []): void
{
    $viewFile = APP_ROOT . '/app/views/' . $view . '.php';

    if (!is_file($viewFile)) {
        throw new RuntimeException('Vue introuvable : ' . $view);
    }

    $title = (string) ($data['title'] ?? 'NOVA SHOP');

    extract($data, EXTR_SKIP);

    require APP_ROOT . '/app/views/layout.php';
}

function set_flash(string $type, string $message): void
{
    $allowedTypes = ['success', 'error', 'info', 'warning'];

    if (!in_array($type, $allowedTypes, true)) {
        $type = 'info';
    }

    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flash(): ?array
{
    $flash = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);

    return is_array($flash) ? $flash : null;
}

function csrf_token(): string
{
    if (
        !isset($_SESSION['_csrf'])
        || !is_string($_SESSION['_csrf'])
        || strlen($_SESSION['_csrf']) < 32
    ) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="'
        . h(csrf_token())
        . '">';
}

function verify_csrf(): void
{
    $submitted = $_POST['_csrf'] ?? '';
    $stored = $_SESSION['_csrf'] ?? '';

    if (
        !is_string($submitted)
        || !is_string($stored)
        || $submitted === ''
        || !hash_equals($stored, $submitted)
    ) {
        http_response_code(419);
        exit('La session du formulaire a expiré. Rechargez la page et réessayez.');
    }
}

function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Méthode non autorisée.');
    }
}

function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;

    return is_array($user) && isset($user['id'])
        ? $user
        : null;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    unset($_SESSION['_csrf']);

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => (string) $user['name'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
    ];
}

function require_login(string $afterLogin = 'home'): void
{
    if (current_user() !== null) {
        return;
    }

    $_SESSION['after_login'] = $afterLogin;
    set_flash('info', 'Connectez-vous pour continuer.');
    redirect_to('login');
}

function require_admin(): void
{
    if (current_user() === null) {
        require_login('admin');
    }

    global $pdo;

    $user = current_user();

    if ($user === null) {
        require_login('admin');
    }

    $statement = $pdo->prepare('SELECT role FROM users WHERE id = ? LIMIT 1');
    $statement->execute([(int) $user['id']]);
    $role = $statement->fetchColumn();

    if ($role === false) {
        unset($_SESSION['user']);
        set_flash('info', 'Reconnectez-vous pour continuer.');
        redirect_to('login');
    }

    if ($role !== 'admin') {
        http_response_code(403);
        render('errors/403', ['title' => 'Accès refusé']);
        exit;
    }

    $_SESSION['user']['role'] = 'admin';
}

function cart_count(): int
{
    $cart = $_SESSION['cart'] ?? [];

    if (!is_array($cart)) {
        return 0;
    }

    $count = 0;

    foreach ($cart as $quantity) {
        if (is_numeric($quantity)) {
            $count += max(0, min(99, (int) $quantity));
        }
    }

    return $count;
}

function decimal_to_cents(string|int|float $amount): int
{
    $amount = trim((string) $amount);

    if (!preg_match('/^(\d+)(?:\.(\d{1,2}))?$/', $amount, $matches)) {
        return 0;
    }

    $whole = (int) $matches[1];
    $fraction = str_pad($matches[2] ?? '', 2, '0');

    return ($whole * 100) + (int) $fraction;
}

function cents_to_decimal(int $cents): string
{
    $cents = max(0, $cents);

    return intdiv($cents, 100)
        . '.'
        . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function format_cents(int $cents): string
{
    $amount = number_format($cents / 100, 2, ',', ' ');
    $currency = (string) (($GLOBALS['config']['currency'] ?? 'EUR'));

    return $currency === 'EUR'
        ? $amount . ' €'
        : $amount . ' ' . $currency;
}

function normalize_price_input(string $value): ?string
{
    $value = str_replace(',', '.', trim($value));

    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value)) {
        return null;
    }

    [$whole, $fraction] = array_pad(explode('.', $value, 2), 2, '');
    $whole = ltrim($whole, '0');

    if ($whole === '') {
        $whole = '0';
    }

    return $whole . '.' . str_pad($fraction, 2, '0');
}

function product_image_src(string $imageUrl): string
{
    $imageUrl = trim($imageUrl);

    if (
        filter_var($imageUrl, FILTER_VALIDATE_URL)
        && strtolower((string) parse_url($imageUrl, PHP_URL_SCHEME)) === 'https'
    ) {
        return $imageUrl;
    }

    return asset('img/placeholder.svg');
}

function order_status_label(string $status): string
{
    $labels = [
        'pending' => 'En attente',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'completed' => 'Terminée',
        'cancelled' => 'Annulée',
    ];

    return $labels[$status] ?? $status;
}

function order_transition_options(string $status): array
{
    return match ($status) {
        'pending' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['completed'],
        default => [],
    };
}