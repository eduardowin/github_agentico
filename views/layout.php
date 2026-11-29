<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(APP_NAME) ?>: tareas, plazos y documentos de tu equipo en un solo lugar.">
    <title><?= e($title ?? APP_NAME) ?></title>
    <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<?= $content ?>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
