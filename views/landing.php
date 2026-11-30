<header class="site-header">
    <div class="container nav">
        <?php require __DIR__ . '/partials/brand.php'; ?>
        <button class="nav-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Abrir menú">
            <span></span><span></span><span></span>
        </button>
        <nav id="nav-links" class="nav-links">
            <a href="#funciones">Funciones</a>
            <a href="#como-funciona">Cómo funciona</a>
            <a href="#profesionales">Profesionales</a>
            <a href="#quienes-somos">Quiénes somos</a>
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

    <section id="profesionales" class="section section-alt">
        <div class="container">
            <h2 class="section-title">Profesionales que ya confían en nosotros</h2>
            <p class="section-sub">Equipos de todo tipo organizan su trabajo con <?= e(APP_NAME) ?>.</p>
            <div class="carousel" data-carousel data-interval="3000" role="region" aria-roledescription="carrusel" aria-label="Profesionales">
                <div class="carousel-track">
                    <figure class="carousel-slide" role="group" aria-roledescription="diapositiva" aria-label="1 de 5">
                        <img src="/assets/img/profesionales/profesional-1.svg" width="400" height="500" alt="Retrato de Laura Méndez, directora de proyectos (imagen generada por IA)">
                        <figcaption><b>Laura Méndez</b><span>Directora de proyectos</span></figcaption>
                    </figure>
                    <figure class="carousel-slide" role="group" aria-roledescription="diapositiva" aria-label="2 de 5">
                        <img src="/assets/img/profesionales/profesional-2.svg" width="400" height="500" alt="Retrato de Carlos Ortega, líder de ingeniería (imagen generada por IA)" loading="lazy">
                        <figcaption><b>Carlos Ortega</b><span>Líder de ingeniería</span></figcaption>
                    </figure>
                    <figure class="carousel-slide" role="group" aria-roledescription="diapositiva" aria-label="3 de 5">
                        <img src="/assets/img/profesionales/profesional-3.svg" width="400" height="500" alt="Retrato de Amara Diallo, diseñadora de producto (imagen generada por IA)" loading="lazy">
                        <figcaption><b>Amara Diallo</b><span>Diseñadora de producto</span></figcaption>
                    </figure>
                    <figure class="carousel-slide" role="group" aria-roledescription="diapositiva" aria-label="4 de 5">
                        <img src="/assets/img/profesionales/profesional-4.svg" width="400" height="500" alt="Retrato de Sofía Ríos, analista de operaciones (imagen generada por IA)" loading="lazy">
                        <figcaption><b>Sofía Ríos</b><span>Analista de operaciones</span></figcaption>
                    </figure>
                    <figure class="carousel-slide" role="group" aria-roledescription="diapositiva" aria-label="5 de 5">
                        <img src="/assets/img/profesionales/profesional-5.svg" width="400" height="500" alt="Retrato de Mateo Vargas, consultor de negocio (imagen generada por IA)" loading="lazy">
                        <figcaption><b>Mateo Vargas</b><span>Consultor de negocio</span></figcaption>
                    </figure>
                </div>
                <button type="button" class="carousel-btn carousel-prev" aria-label="Anterior">‹</button>
                <button type="button" class="carousel-btn carousel-next" aria-label="Siguiente">›</button>
                <div class="carousel-dots"><button type="button" class="carousel-dot" aria-label="Ir a la diapositiva 1"></button><button type="button" class="carousel-dot" aria-label="Ir a la diapositiva 2"></button><button type="button" class="carousel-dot" aria-label="Ir a la diapositiva 3"></button><button type="button" class="carousel-dot" aria-label="Ir a la diapositiva 4"></button><button type="button" class="carousel-dot" aria-label="Ir a la diapositiva 5"></button></div>
            </div>
            <p class="carousel-note">Las personas mostradas son imágenes generadas por inteligencia artificial.</p>
        </div>
    </section>

    <section id="quienes-somos" class="section">
        <div class="container">
            <h2 class="section-title">Quiénes somos</h2>
            <p class="section-sub">Un equipo que cree que organizarse no debería ser complicado.</p>
            <p class="about-text">Nacimos para ayudar a equipos pequeños a dejar atrás los correos y las hojas de cálculo. Llevamos más de una década acompañando a profesionales y empresas para que cada proyecto avance con claridad, plazos realistas y responsables definidos.</p>
            <!-- Cifras de ejemplo (proyecto de demostración): edítalas aquí -->
            <dl class="about-stats">
                <div class="about-stat"><dt>Años de experiencia</dt><dd>10+</dd></div>
                <div class="about-stat"><dt>Equipos activos</dt><dd>500+</dd></div>
                <div class="about-stat"><dt>Proyectos gestionados</dt><dd>12.000+</dd></div>
                <div class="about-stat"><dt>Clientes satisfechos</dt><dd>98 %</dd></div>
            </dl>
            <div class="features about-values">
                <article class="feature">
                    <div class="feature-icon">◎</div>
                    <h3>Claridad</h3>
                    <p>Herramientas simples que muestran lo importante sin ruido.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">♥</div>
                    <h3>Cercanía</h3>
                    <p>Hablamos contigo, escuchamos a tu equipo y mejoramos a su ritmo.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">⚿</div>
                    <h3>Seguridad</h3>
                    <p>Cuidamos tus datos como si fueran nuestros.</p>
                </article>
            </div>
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
        <nav><a href="#funciones">Funciones</a><a href="#quienes-somos">Quiénes somos</a><a href="#precios">Precios</a><a href="/login">Acceso</a></nav>
    </div>
</footer>
