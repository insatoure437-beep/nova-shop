<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

function ask_cli(string $message): string
{
    fwrite(STDOUT, $message);
    $input = fgets(STDIN);

    return trim($input === false ? '' : $input);
}

$name = ask_cli('Nom administrateur : ');
$email = strtolower(ask_cli('Adresse e-mail : '));
$password = ask_cli('Mot de passe (au moins 8 caractères) : ');

if (string_length($name) < 2 || string_length($name) > 120) {
    fwrite(STDERR, "Nom invalide.\n");
    exit(1);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    fwrite(STDERR, "Adresse e-mail invalide.\n");
    exit(1);
}

if (strlen($password) < 8 || strlen($password) > 200) {
    fwrite(STDERR, "Le mot de passe doit contenir entre 8 et 200 caractères.\n");
    exit(1);
}

$statement = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$statement->execute([$email]);
$userId = $statement->fetchColumn();

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

if ($userId !== false) {
    $update = $pdo->prepare(
        'UPDATE users
         SET name = ?, password_hash = ?, role = "admin"
         WHERE id = ?'
    );
    $update->execute([$name, $passwordHash, (int) $userId]);

    fwrite(STDOUT, "Le compte existant a été promu administrateur.\n");
} else {
    $insert = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, role)
         VALUES (?, ?, ?, "admin")'
    );
    $insert->execute([$name, $email, $passwordHash]);

    fwrite(STDOUT, "Compte administrateur créé.\n");
}