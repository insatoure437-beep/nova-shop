<?php
declare(strict_types=1);

final class AuthController
{
    public function registerForm(): void
    {
        if (current_user() !== null) {
            redirect_to('home');
        }

        render('auth/register', [
            'title' => 'Créer un compte',
            'errors' => [],
            'old' => ['name' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        require_post();
        verify_csrf();

        if (current_user() !== null) {
            redirect_to('home');
        }

        $name = trim(post_string('name'));
        $email = strtolower(trim(post_string('email')));
        $password = post_string('password');
        $confirmation = post_string('password_confirmation');

        $errors = [];

        if (string_length($name) < 2 || string_length($name) > 120) {
            $errors[] = 'Le nom doit contenir entre 2 et 120 caractères.';
        }

        if (
            strlen($email) > 190
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if (strlen($password) < 8 || strlen($password) > 200) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($password !== $confirmation) {
            $errors[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($errors !== []) {
            render('auth/register', [
                'title' => 'Créer un compte',
                'errors' => $errors,
                'old' => ['name' => $name, 'email' => $email],
            ]);
            return;
        }

        global $pdo;

        try {
            $statement = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash)
                 VALUES (?, ?, ?)'
            );

            $statement->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
            ]);

            login_user([
                'id' => (int) $pdo->lastInsertId(),
                'name' => $name,
                'email' => $email,
                'role' => 'customer',
            ]);

            unset($_SESSION['after_login']);
            set_flash('success', 'Votre compte a été créé.');
            redirect_to('home');
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }

            render('auth/register', [
                'title' => 'Créer un compte',
                'errors' => ['Cette adresse e-mail est déjà utilisée.'],
                'old' => ['name' => $name, 'email' => $email],
            ]);
        }
    }

    public function loginForm(): void
    {
        if (current_user() !== null) {
            redirect_to('home');
        }

        render('auth/login', [
            'title' => 'Connexion',
            'errors' => [],
            'old' => ['email' => ''],
        ]);
    }

    public function login(): void
    {
        require_post();
        verify_csrf();

        $email = strtolower(trim(post_string('email')));
        $password = post_string('password');

        global $pdo;

        $statement = $pdo->prepare(
            'SELECT id, name, email, password_hash, role
             FROM users
             WHERE email = ?
             LIMIT 1'
        );
        $statement->execute([$email]);
        $user = $statement->fetch();

        if (
            !$user
            || !password_verify($password, (string) $user['password_hash'])
        ) {
            render('auth/login', [
                'title' => 'Connexion',
                'errors' => ['Adresse e-mail ou mot de passe incorrect.'],
                'old' => ['email' => $email],
            ]);
            return;
        }

        login_user($user);

        $destination = (string) ($_SESSION['after_login'] ?? 'home');
        unset($_SESSION['after_login']);

        $allowedDestinations = ['home', 'checkout', 'orders', 'admin'];

        if (!in_array($destination, $allowedDestinations, true)) {
            $destination = 'home';
        }

        if ($destination === 'admin' && $user['role'] !== 'admin') {
            $destination = 'home';
        }

        set_flash('success', 'Vous êtes connecté.');
        redirect_to($destination);
    }

    public function logout(): void
    {
        require_post();
        verify_csrf();

        unset($_SESSION['user'], $_SESSION['after_login'], $_SESSION['_csrf']);
        session_regenerate_id(true);

        set_flash('success', 'Vous êtes déconnecté.');
        redirect_to('home');
    }
}