<section class="home-hero">
    <div class="hero-copy">
        <h1 class="hero-title">Bienvenido a MaxNBob</h1>
        <?php if (isset($_SESSION['usuario_nombre'])): ?>
            <p>Hola, <?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.</p>
        <?php endif; ?>
        <p class="hero-description">Encuentra sesiones de adiestramiento para tu perro y consulta sus datos desde tu cuenta.</p>
        <div class="hero-actions">
            <a class="btn btn--primary" href="?pagina=servicios">Ver servicios</a>
        </div>
    </div>
    <div class="hero-media">
        <img src="assets/img/fotoPrincipal.jpeg" alt="">
    </div>
</section>
<section class="home-features section" aria-labelledby="home-features-title">
    <div class="section-heading section-heading--center">
        <h2 id="home-features-title" class="section-heading__title">¿Qué puedes hacer en MaxNBob?</h2>
    </div>
    <div class="feature-strip">
        <div class="feature-strip__inner">
            <article class="feature">
                <img class="feature__icon" src="assets/icons/verde/paw-print.svg" width="40" height="40" alt="">
                <div>
                    <h3 class="feature__title"><a href="?pagina=servicios">Explora los servicios</a></h3>
                    <p class="feature__text">Compara sesiones de adiestramiento según el profesional, la ciudad, el precio y la duración.</p>
                </div>
            </article>
            <article class="feature">
                <img class="feature__icon" src="assets/icons/verde/dog.svg" width="40" height="40" alt="">
                <div>
                    <h3 class="feature__title"><a href="?pagina=mis-perros">Consulta las fichas de tus perros</a></h3>
                    <p class="feature__text">Inicia sesión para ver los perros vinculados a tu cuenta y consultar su raza y fecha de nacimiento.</p>
                </div>
            </article>
        </div>
    </div>
</section>
