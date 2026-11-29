<?php

declare(strict_types=1);

/*
 * Arranque común de la aplicación: configuración, errores, sesión y clases.
 * Las variables de entorno llegan desde docker-compose (env_file: .env).
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_NAME', getenv('APP_NAME') ?: 'Orbita');
define('IS_PRODUCTION', APP_ENV === 'production');

// Errores: visibles en local, solo al log en producción
ini_set('display_errors', IS_PRODUCTION ? '0' : '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require BASE_PATH . '/src/helpers.php';
require BASE_PATH . '/src/Database.php';
require BASE_PATH . '/src/Csrf.php';
require BASE_PATH . '/src/Auth.php';

// Sesión segura
session_name('orbita_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => IS_PRODUCTION,   // en producción solo por HTTPS (Caddy)
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
