<?php

declare(strict_types=1);

/*
 * Crea un usuario desde la línea de comandos.
 *
 * Local:
 *   docker compose exec app php bin/create-user.php "Nombre" email@dominio.com "contraseña"
 * Producción:
 *   docker compose -f docker-compose.prod.yml exec app php bin/create-user.php "Nombre" email@dominio.com "contraseña"
 */

if (PHP_SAPI !== 'cli') {
    exit("Solo se puede ejecutar desde la línea de comandos.\n");
}

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/src/helpers.php';
require BASE_PATH . '/src/Database.php';
require BASE_PATH . '/src/Auth.php';

[$script, $name, $email, $password] = array_pad($argv, 4, null);

if (!$name || !$email || !$password) {
    exit("Uso: php bin/create-user.php \"Nombre\" email@dominio.com \"contraseña\"\n");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Email no válido.\n");
}
if (strlen($password) < 8) {
    exit("La contraseña debe tener al menos 8 caracteres.\n");
}

try {
    $id = Auth::createUser($name, $email, $password);
    echo "Usuario creado con id {$id}.\n";
} catch (PDOException $e) {
    if ($e->getCode() === '23505') {
        exit("Ya existe un usuario con ese email.\n");
    }
    throw $e;
}
