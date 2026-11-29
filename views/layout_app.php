<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($title ?? APP_NAME) ?></title>
    <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<header class="app-header">
    <div class="container nav">
        <?php require __DIR__ . '/partials/brand.php'; ?>
        <div class="user-menu">
            <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
            <span class="user-name"><?= e($user['name']) ?></span>
            <form method="post" action="/logout">
                <?= Csrf::field() ?>
                <button type="submit" class="btn btn-ghost btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </div>
</header>
<?= $content ?>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
