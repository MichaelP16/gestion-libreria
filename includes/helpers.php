<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** URL base del proyecto (funciona en la raíz o en una subcarpeta). */
if (!defined('BASE_URL')) {
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $proj = realpath(__DIR__ . '/..') ?: '';
    $rel  = ($root !== '' && str_starts_with($proj, $root))
        ? str_replace('\\', '/', substr($proj, strlen($root)))
        : '';
    define('BASE_URL', rtrim($rel, '/'));
}

/** Escapa texto para imprimirlo en HTML (evita XSS). */
function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

/** Redirige y termina la ejecución. */
function redirect(string $path): never
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Mensajes flash (una sola vez). */
function flash(?string $type = null, ?string $msg = null): ?array
{
    if ($type !== null) {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Token CSRF. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Aborta si el token POST no es válido. */
function csrf_check(): void
{
    $ok = isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
    if (!$ok) {
        http_response_code(419);
        exit('Solicitud no válida (token CSRF).');
    }
}
