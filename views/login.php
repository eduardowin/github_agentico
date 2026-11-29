<main class="auth">
    <div class="auth-card">
        <?php require __DIR__ . '/partials/brand.php'; ?>
        <h1>Inicia sesión</h1>
        <p class="muted">Accede a tu espacio de trabajo.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="status"><?= e($success) ?></div>
        <?php endif; ?>

        <form method="post" action="/login" class="form" novalidate>
            <?= Csrf::field() ?>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" required
                   value="<?= e($email ?? '') ?>" placeholder="tu@empresa.com" <?= empty($email) ? 'autofocus' : '' ?>>

            <label for="password">Contraseña</label>
            <div class="password-field">
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       placeholder="••••••••" <?= !empty($email) ? 'autofocus' : '' ?>>
                <button type="button" class="password-toggle" data-toggle-password="password" aria-label="Mostrar contraseña">Ver</button>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
        </form>

        <?php if (!IS_PRODUCTION): ?>
            <p class="dev-hint">Entorno local · usuario demo: <code>demo@orbita.local</code> / <code>demo1234</code></p>
        <?php endif; ?>

        <a href="/" class="back-link">← Volver a la página principal</a>
    </div>
</main>
