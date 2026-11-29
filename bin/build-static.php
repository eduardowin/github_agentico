<?php

declare(strict_types=1);

/*
 * Genera una versión estática de la landing para GitHub Pages.
 *
 *   php bin/build-static.php [directorio_salida]
 *
 * Variables de entorno opcionales:
 *   APP_NAME   Nombre del producto (por defecto "Orbita").
 *   LOGIN_URL  URL del login real (p. ej. https://app.midominio.com/login).
 *              Si no se define, los botones de acceso apuntan a la sección de precios.
 *
 * No arranca sesión ni base de datos: solo usa los helpers y las vistas.
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_ENV', 'static');
define('APP_NAME', getenv('APP_NAME') ?: 'Orbita');
define('IS_PRODUCTION', true);

require BASE_PATH . '/src/helpers.php';

$outDir   = rtrim($argv[1] ?? BASE_PATH . '/dist', '/\\');
$loginUrl = trim((string) getenv('LOGIN_URL')) ?: '#precios';

// 1. Renderizar la landing con su layout
ob_start();
view('landing', ['title' => APP_NAME . ' · Organiza el trabajo de tu equipo', 'bodyClass' => 'page-landing']);
$html = ob_get_clean();

// 2. Adaptar rutas: Pages sirve el sitio bajo /<repo>/, así que las rutas absolutas no sirven
$html = strtr($html, [
    'href="/assets/' => 'href="assets/',
    'src="/assets/'  => 'src="assets/',
    'href="/login"'  => 'href="' . e($loginUrl) . '"',
    'href="/"'       => 'href="./"',
]);

// 3. Escribir salida y copiar assets
if (!is_dir($outDir) && !mkdir($outDir, 0755, true)) {
    fwrite(STDERR, "No se pudo crear $outDir\n");
    exit(1);
}

file_put_contents($outDir . '/index.html', $html);
file_put_contents($outDir . '/.nojekyll', '');

$src = BASE_PATH . '/public/assets';
$it  = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);
foreach ($it as $item) {
    $target = $outDir . '/assets/' . substr($item->getPathname(), strlen($src) + 1);
    $item->isDir() ? (is_dir($target) || mkdir($target, 0755, true)) : copy($item->getPathname(), $target);
}

echo "Landing estática generada en $outDir\n";
