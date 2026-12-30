<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Fonctions communes
|--------------------------------------------------------------------------
| Ce fichier démarre la session et fournit des fonctions réutilisées
| par les pages. Il ne crée pas une deuxième connexion PDO.
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function text_length(string $value): int
{
    // Compte les caractères UTF-8 sans dépendre de l'extension mbstring.
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? strlen($value) : $count;
}

function first_character(string $value): string
{
    if (preg_match('/^./us', $value, $matches) === 1) {
        return $matches[0];
    }
    return '';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token(): bool
{
    $submittedToken = $_POST['csrf_token'] ?? '';

    return is_string($submittedToken)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submittedToken);
}

function require_inscrit(): void
{
    if (empty($_SESSION['member_id'])) {
        set_flash('error', 'Veuillez vous connecter pour accéder à cette page.');
        header('Location: inscrit.php');
        exit;
    }
}
