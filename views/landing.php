<header class="site-header">
    <div class="container nav">
        <?php require __DIR__ . '/partials/brand.php'; ?>
        <button class="nav-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Abrir menú">
            <span></span><span></span><span></span>
        </button>
        <nav id="nav-links" class="nav-links">
            <a href="#funciones">Funciones</a>
            <a href="#como-funciona">Cómo funciona</a>
            <a href="#precios">Precios</a>
            <a href="/login" class="btn btn-primary btn-sm">Iniciar sesión</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">Gestión de proyectos para equipos pequeños</p>
                <h1>Todo el trabajo de tu equipo, en una sola órbita.</h1>
                <p class="lead">Tareas, plazos y documentos en un único panel. Deja de perseguir correos y hojas de cálculo: <?= e(APP_NAME) ?> te dice qué toca hoy y quién se encarga.</p>
                <div class="hero-actions">
                    <a href="/login" class="btn btn-primary">Empezar ahora</a>
                    <a href="#como-funciona" class="btn btn-ghost">Ver cómo funciona</a>
                </div>
                <p class="hero-note">Sin tarjeta · Configuración en 5 minutos</p>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="mock">
                    <div class="mock-bar"><i></i><i></i><i></i></div>
                    <div class="mock-body">
                        <div class="mock-col">
                            <h4>Por hacer</h4>
                            <div class="mock-card"><b>Diseñar propuesta</b><span class="tag tag-amber">Hoy</span></div>
                            <div class="mock-card"><b>Revisar contrato</b><span class="tag">Vie</span></div>
                        </div>
                        <div class="mock-col">
                            <h4>En curso</h4>
                            <div class="mock-card"><b>Lanzamiento web</b><span class="progress"><span style="width:65%"></span></span></div>
                        </div>
                        <div class="mock-col">
                            <h4>Hecho</h4>
                            <div class="mock-card done"><b>Kick-off cliente</b><span class="tag tag-green">✓</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="funciones" class="section">
        <div class="container">
            <h2 class="section-title">La mejor forma de trabajar juntos</h2>
            <p class="section-sub">Sin menús infinitos ni configuraciones eternas.</p>
            <div class="features">
                <article class="feature">
                    <div class="feature-icon">✓</div>
                    <h3>Tareas claras</h3>
                    <p>Cada tarea tiene un responsable y una fecha. Nada se queda en el aire.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">◷</div>
                    <h3>Plazos a la vista</h3>
                    <p>Un vistazo a la semana y sabes qué está en riesgo antes de que sea tarde.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">▤</div>
                    <h3>Documentos en su sitio</h3>
                    <p>Adjunta archivos a cada proyecto y encuéntralos en segundos.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">⚿</div>
                    <h3>Seguro por defecto</h3>
                    <p>Datos alojados en Europa, conexiones cifradas y copias de seguridad diarias.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="como-funciona" class="section section-alt">
        <div class="container">
            <h2 class="section-title">Así de sencillo</h2>
            <ol class="steps">
                <li><span>1</span><h3>Crea tu espacio</h3><p>Pon nombre a tu equipo e invita a tus compañeros.</p></li>
                <li><span>2</span><h3>Añade proyectos</h3><p>Divide el trabajo en tareas y asigna responsables.</p></li>
                <li><span>3</span><h3>Avanza cada día</h3><p>Tu página de inicio te muestra lo que importa hoy.</p></li>
            </ol>
        </div>
    </section>

    <section id="precios" class="section">
        <div class="container">
            <h2 class="section-title">Precios simples</h2>
            <p class="section-sub">Empieza gratis y crece cuando lo necesites.</p>
            <div class="pricing">
                <article class="plan">
                    <h3>Básico</h3>
                    <p class="price">0 €<small>/mes</small></p>
                    <ul><li>Hasta 3 usuarios</li><li>5 proyectos</li><li>1 GB de archivos</li></ul>
                    <a href="/login" class="btn btn-ghost btn-block">Empezar gratis</a>
                </article>
                <article class="plan plan-featured">
                    <p class="plan-badge">Más popular</p>
                    <h3>Equipo</h3>
                    <p class="price">9 €<small>/usuario/mes</small></p>
                    <ul><li>Usuarios ilimitados</li><li>Proyectos ilimitados</li><li>50 GB de archivos</li><li>Soporte prioritario</li></ul>
                    <a href="/login" class="btn btn-primary btn-block">Probar 14 días</a>
                </article>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container cta-inner">
            <h2>¿Listo para poner orden?</h2>
            <a href="/login" class="btn btn-light">Entrar en <?= e(APP_NAME) ?></a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© <?= date('Y') ?> <?= e(APP_NAME) ?>. Proyecto de demostración.</p>
        <nav><a href="#funciones">Funciones</a><a href="#precios">Precios</a><a href="/login">Acceso</a></nav>
    </div>
</footer>
