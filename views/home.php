<?php
$firstName = explode(' ', trim($user['name']))[0];
$hour = (int) date('G');
$greeting = $hour < 13 ? 'Buenos días' : ($hour < 20 ? 'Buenas tardes' : 'Buenas noches');
$lastLogin = $user['last_login_at'] ? date('d/m/Y H:i', strtotime($user['last_login_at'])) : '—';
$memberSince = date('d/m/Y', strtotime($user['created_at']));

// Datos de ejemplo: sustituir por consultas reales cuando exista el módulo de tareas
$tasks = [
    ['title' => 'Preparar propuesta para cliente', 'due' => 'Hoy', 'tag' => 'tag-amber'],
    ['title' => 'Revisar presupuesto del trimestre', 'due' => 'Mañana', 'tag' => ''],
    ['title' => 'Reunión de seguimiento del equipo', 'due' => 'Viernes', 'tag' => ''],
];
?>
<main class="container dashboard">
    <section class="welcome">
        <h1><?= e($greeting) ?>, <?= e($firstName) ?> 👋</h1>
        <p class="muted">Esto es lo que tienes pendiente hoy.</p>
    </section>

    <section class="stats" aria-label="Resumen">
        <article class="stat"><p class="stat-label">Tareas abiertas</p><p class="stat-value">12</p></article>
        <article class="stat"><p class="stat-label">Vencen esta semana</p><p class="stat-value">4</p></article>
        <article class="stat"><p class="stat-label">Proyectos activos</p><p class="stat-value">3</p></article>
        <article class="stat"><p class="stat-label">Completadas (7 días)</p><p class="stat-value">18</p></article>
    </section>

    <div class="dash-grid">
        <section class="panel">
            <h2>Próximas tareas</h2>
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li>
                        <label><input type="checkbox"> <?= e($task['title']) ?></label>
                        <span class="tag <?= e($task['tag']) ?>"><?= e($task['due']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="muted small">Datos de ejemplo. Aquí conectarás tu propio módulo.</p>
        </section>

        <aside class="panel">
            <h2>Tu cuenta</h2>
            <dl class="account">
                <dt>Nombre</dt><dd><?= e($user['name']) ?></dd>
                <dt>Email</dt><dd><?= e($user['email']) ?></dd>
                <dt>Miembro desde</dt><dd><?= e($memberSince) ?></dd>
                <dt>Último acceso</dt><dd><?= e($lastLogin) ?></dd>
            </dl>
        </aside>
    </div>
</main>
