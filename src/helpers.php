<?php

declare(strict_types=1);

/** Escapa texto para imprimirlo en HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Renderiza una vista dentro del layout. */
function view(string $template, array $data = [], string $layout = 'layout'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require BASE_PATH . '/views/' . $template . '.php';
    $content = ob_get_clean();
    require BASE_PATH . '/views/' . $layout . '.php';
}

/** Redirige y termina la ejecución. */
function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

/** Guarda un mensaje para mostrarlo en la siguiente petición. */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

/** Guarda / recupera valores antiguos de un formulario. */
function old(string $key, ?array $set = null): string
{
    if ($set !== null) {
        $_SESSION['_old'] = $set;
        return '';
    }
    $value = $_SESSION['_old'][$key] ?? '';
    return (string) $value;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

/** IP del cliente (Apache ya la corrige con mod_remoteip detrás de Caddy). */
function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}
