<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Configuración general -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gastronomía | Bacalar Tourism</title>

    <meta name="description" content="Descubre la gastronomía, los sabores y la cocina tradicional de Bacalar.">

    <!-- Conexiones anticipadas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <!-- Tipografías: carga asíncrona -->
    <link
        rel="preload"
        as="style"
        href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap"
        onload="this.onload=null;this.rel='stylesheet'"
    >

    <!-- Alternativa si JavaScript está desactivado -->
    <noscript>
        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap"
        >
    </noscript>

    <!-- Bootstrap -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >

    <!-- Estilos compartidos del proyecto -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <!-- Estilos exclusivos de Gastronomía -->
    <link rel="stylesheet" href="{{ asset('css/gastronomia.css') }}">

</head>


<body class="gastronomia-page">

    <!-- ==================================================
         1. ENCABEZADO PRINCIPAL
    =================================================== -->

<header class="hero-section gastronomia-hero" id="hero">

    <div class="hero-media-container">

        <img
            src="{{ asset('img/gastronomia/hero-gastronomia.webp') }}"
            alt="Preparación tradicional de alimentos"
            class="hero-bg-image"
            fetchpriority="high"
            loading="eager"
        >

        <div class="hero-overlay"></div>

    </div>
        <div class="container-bacalar hero-content">

            <!-- Logos institucionales -->
            <div class="hero-top-bar">
                <div class="hero-brand-group">

                    <img src="{{ asset('img/gastronomia/logo-upb.webp') }}"
                         alt="Universidad Politécnica de Bacalar"
                         class="hero-logo-upb">

                    <img src="{{ asset('img/branding/line-separator.svg') }}"
                         alt=""
                         class="hero-divider">

                    <img src="{{ asset('img/gastronomia/logo-pueblo-magico.webp') }}"
                         alt="Pueblo Mágico"
                         class="hero-logo-pm">

                </div>
            </div>

            <!-- Título principal -->
            <div class="hero-center-brand gastronomia-hero-copy">

                <span class="gastronomia-kicker">
                    Descubre los sabores de Bacalar
                </span>

                <h1>Gastronomía</h1>

                <p>
                    Tradición, cultura y sabor en cada platillo.
                </p>

            </div>

            <!-- Botón principal -->
            <div class="hero-bottom-action">

                <a href="#sec-nav" class="btn-hero-cta">
                    <span>Explorar gastronomía</span>

                    <span class="cta-icon">
                        <img src="{{ asset('img/hero/arrow-right.svg') }}"
                             alt="">
                    </span>
                </a>

            </div>
        </div>
    </header>

    <!-- ==================================================
         2. NAVEGACIÓN SECUNDARIA
    =================================================== -->

    <nav class="secondary-nav-section"
         id="sec-nav"
         aria-label="Navegación gastronómica">

        <div class="container-bacalar secondary-nav-container">

            <div class="secondary-nav-scroll-wrapper">

                <ul class="secondary-nav-list">

                    <li class="secondary-nav-item">
                        <a href="{{ route('home') }}" class="nav-link-sec">
                            Inicio
                        </a>
                    </li>

                    <li class="secondary-nav-item">
                        <a href="#tradicion" class="nav-link-sec"
                           data-spy="tradicion">
                            Tradición
                        </a>
                    </li>

                    <li class="secondary-nav-item">
                        <a href="#platillos" class="nav-link-sec"
                           data-spy="platillos">
                            Platillos típicos
                        </a>
                    </li>

                    <li class="secondary-nav-item">
                        <a href="#restaurantes" class="nav-link-sec"
                           data-spy="restaurantes">
                            Dónde comer
                        </a>
                    </li>

                    <li class="secondary-nav-item">
                        <a href="#bebidas" class="nav-link-sec"
                           data-spy="bebidas">
                            Bebidas y postres
                        </a>
                    </li>

                    <li class="secondary-nav-item">
                        <a href="#recomendaciones" class="nav-link-sec"
                           data-spy="recomendaciones">
                            Recomendaciones
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- ==================================================
         CONTENIDO PRINCIPAL
    =================================================== -->

    <main>

        <!-- 3. Introducción gastronómica -->

        <section class="culture-section" id="tradicion">

            <div class="section-shell">

                <div class="culture-narrative gastronomia-intro">

                    <div class="culture-copy">

                        <span class="section-eyebrow">
                            Identidad gastronómica
                        </span>

                        <h2 class="section-title">
                            Los sabores de nuestra tierra
                        </h2>

                        <p class="section-text">
                            La gastronomía de Bacalar reúne tradiciones
                            mayas, ingredientes regionales e influencias
                            del Caribe mexicano.
                        </p>

                        <p class="section-text">
                            Desde los platillos preparados con achiote
                            hasta los pescados, las tortillas artesanales
                            y los dulces tradicionales, cada sabor forma
                            parte de la riqueza cultural de la región.
                        </p>

                        <blockquote class="culture-quote">
                            <p>
                                Un destino que también se descubre
                                a través de sus sabores.
                            </p>
                        </blockquote>

                    </div>

                    <figure class="culture-photo">
                        <div class="gastronomia-placeholder"
                             data-image="tradicion.webp"
                             role="img"
                             aria-label="Cocina tradicional de la región">
                            <span>Cocina regional</span>
                        </div>
                    </figure>

                </div>
            </div>
        </section>

        <!-- 4. Platillos tradicionales -->

        @php
            $platillos = [
                [
                    'id' => 'cochinita',
                    'nombre' => 'Cochinita pibil',
                    'categoria' => 'Cocina tradicional',
                    'imagen' => 'cochinita-pibil.webp',
                    'descripcion' => 'Carne de cerdo marinada con achiote y naranja agria.',
                    'detalle' => 'Platillo tradicional de la península de Yucatán, preparado con carne de cerdo marinada y cocinada lentamente.',
                    'ingredientes' => 'Cerdo, achiote, naranja agria y hojas de plátano.'
                ],
                [
                    'id' => 'pescado',
                    'nombre' => 'Pescado Tikin Xic',
                    'categoria' => 'Sabores del Caribe',
                    'imagen' => 'pescado-tikin-xic.webp',
                    'descripcion' => 'Pescado marinado con achiote y especias regionales.',
                    'detalle' => 'Preparación tradicional de pescado característica de la cocina de la península de Yucatán.',
                    'ingredientes' => 'Pescado, achiote, cítricos, cebolla y especias.'
                ],
                [
                    'id' => 'panuchos',
                    'nombre' => 'Panuchos',
                    'categoria' => 'Antojitos regionales',
                    'imagen' => 'panuchos.webp',
                    'descripcion' => 'Tortillas rellenas de frijol acompañadas de carne y vegetales.',
                    'detalle' => 'Antojito yucateco elaborado con tortillas de maíz rellenas de frijoles y diferentes acompañamientos.',
                    'ingredientes' => 'Maíz, frijoles, carne, lechuga y cebolla.'
                ],
                [
                    'id' => 'salbutes',
                    'nombre' => 'Salbutes',
                    'categoria' => 'Antojitos regionales',
                    'imagen' => 'salbutes.webp',
                    'descripcion' => 'Tortillas suaves y fritas con ingredientes frescos.',
                    'detalle' => 'Antojitos elaborados con masa de maíz frita y acompañados de carne, vegetales y salsas.',
                    'ingredientes' => 'Maíz, pollo o pavo, lechuga, tomate y cebolla.'
                ],
                [
                    'id' => 'sopa',
                    'nombre' => 'Sopa de lima',
                    'categoria' => 'Cocina tradicional',
                    'imagen' => 'sopa-de-lima.webp',
                    'descripcion' => 'Caldo aromático con lima y tiras de tortilla.',
                    'detalle' => 'Sopa regional reconocida por su sabor cítrico y sus ingredientes tradicionales.',
                    'ingredientes' => 'Pollo, lima, tortilla, tomate y especias.'
                ],
                [
                    'id' => 'tamales',
                    'nombre' => 'Tamales',
                    'categoria' => 'Tradición regional',
                    'imagen' => 'tamales.webp',
                    'descripcion' => 'Masa de maíz con diferentes rellenos tradicionales.',
                    'detalle' => 'Preparación de origen mesoamericano que cuenta con numerosas variantes en la región.',
                    'ingredientes' => 'Masa de maíz, carne, especias y hojas de plátano.'
                ]
            ];
        @endphp

        <section class="monuments-section gastronomia-platillos"
                 id="platillos">

            <div class="section-shell">

                <div class="section-heading">

                    <span class="section-eyebrow">
                        Cocina regional
                    </span>

                    <h2 class="section-title">
                        Platillos tradicionales
                    </h2>

                    <p class="section-subtitle">
                        Conoce algunos de los sabores más representativos
                        de la cocina regional.
                    </p>

                </div>

                <div class="monuments-grid">

                    @foreach ($platillos as $platillo)

                        <article class="monument-card">

                            <div class="monument-card-media">

                                <div class="gastronomia-placeholder"
                                     data-image="{{ $platillo['imagen'] }}"
                                     role="img"
                                     aria-label="{{ $platillo['nombre'] }}">

                                    <span>{{ $platillo['nombre'] }}</span>

                                </div>

                            </div>

                            <div class="monument-card-body">

                                <span class="card-kicker">
                                    {{ $platillo['categoria'] }}
                                </span>

                                <h3>{{ $platillo['nombre'] }}</h3>

                                <p>{{ $platillo['descripcion'] }}</p>

                                <button type="button"
                                        class="btn-card-link"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-{{ $platillo['id'] }}">

                                    Conocer más <span>→</span>

                                </button>

                            </div>

                        </article>

                    @endforeach

                </div>
            </div>
        </section>

        <!-- 5. Experiencias gastronómicas -->

        <section class="nature-section" id="restaurantes">

            <div class="section-shell">

                <div class="section-heading">

                    <span class="section-eyebrow eyebrow--light">
                        Experiencias culinarias
                    </span>

                    <h2 class="section-title title--light">
                        ¿Dónde comer?
                    </h2>

                    <p class="section-subtitle gastronomia-text-light">
                        Explora diferentes opciones gastronómicas
                        durante tu visita a Bacalar.
                    </p>

                </div>

                <!-- Filtros -->

                <div class="gastronomia-filtros"
                     role="group"
                     aria-label="Filtrar opciones gastronómicas">

                    <button type="button"
                            class="filtro-btn active"
                            data-filter="todos"
                            aria-pressed="true">
                        Todos
                    </button>

                    <button type="button"
                            class="filtro-btn"
                            data-filter="tradicional"
                            aria-pressed="false">
                        Cocina tradicional
                    </button>

                    <button type="button"
                            class="filtro-btn"
                            data-filter="mariscos"
                            aria-pressed="false">
                        Mariscos
                    </button>

                    <button type="button"
                            class="filtro-btn"
                            data-filter="cafeterias"
                            aria-pressed="false">
                        Cafeterías
                    </button>

                </div>

                <!-- Tarjetas de categorías -->

                <div class="cenote-grid" id="restaurantes-grid">

                    <article class="media-card cenote-card"
                             data-category="tradicional">

                        <div class="gastronomia-placeholder"
                             data-image="cocina-tradicional.webp"
                             aria-hidden="true"></div>

                        <div class="media-card-overlay"></div>

                        <div class="media-card-content">

                            <span class="media-card-tag">
                                Sabores locales
                            </span>

                            <h3>Cocina tradicional</h3>

                            <p>
                                Descubre los antojitos y platillos
                                de la región.
                            </p>

                            <a class="gastronomia-map-link"
                               href="https://www.google.com/maps/search/restaurantes+comida+tradicional+Bacalar/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Buscar lugares →
                            </a>

                        </div>
                    </article>

                    <article class="media-card cenote-card"
                             data-category="mariscos">

                        <div class="gastronomia-placeholder"
                             data-image="mariscos.webp"
                             aria-hidden="true"></div>

                        <div class="media-card-overlay"></div>

                        <div class="media-card-content">

                            <span class="media-card-tag">
                                Sabores del Caribe
                            </span>

                            <h3>Pescados y mariscos</h3>

                            <p>
                                Disfruta preparaciones con ingredientes
                                y sabores costeros.
                            </p>

                            <a class="gastronomia-map-link"
                               href="https://www.google.com/maps/search/restaurantes+mariscos+Bacalar/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Buscar lugares →
                            </a>

                        </div>
                    </article>

                    <article class="media-card cenote-card"
                             data-category="cafeterias">

                        <div class="gastronomia-placeholder"
                             data-image="cafeterias.webp"
                             aria-hidden="true"></div>

                        <div class="media-card-overlay"></div>

                        <div class="media-card-content">

                            <span class="media-card-tag">
                                Momentos para disfrutar
                            </span>

                            <h3>Cafeterías</h3>

                            <p>
                                Encuentra espacios para disfrutar
                                desayunos, café y postres.
                            </p>

                            <a class="gastronomia-map-link"
                               href="https://www.google.com/maps/search/cafeterias+Bacalar/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Buscar lugares →
                            </a>

                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- 6. Bebidas y postres -->

        @php
            $especialidades = [
                [
                    'nombre' => 'Pozol',
                    'categoria' => 'Bebida tradicional',
                    'imagen' => 'pozol.webp',
                    'descripcion' => 'Bebida regional elaborada a base de maíz, con variantes que incluyen cacao.'
                ],
                [
                    'nombre' => 'Marquesitas',
                    'categoria' => 'Postre regional',
                    'imagen' => 'marquesitas.webp',
                    'descripcion' => 'Oblea crujiente enrollada con queso de bola u otros rellenos.'
                ],
                [
                    'nombre' => 'Cocadas',
                    'categoria' => 'Dulce tradicional',
                    'imagen' => 'cocadas.webp',
                    'descripcion' => 'Dulces elaborados principalmente con coco y azúcar.'
                ]
            ];
        @endphp

        <section class="experiences-section" id="bebidas">

            <div class="section-shell">

                <div class="section-heading">

                    <span class="section-eyebrow">
                        Sabores para compartir
                    </span>

                    <h2 class="section-title">
                        Bebidas y postres
                    </h2>

                    <p class="section-subtitle">
                        Complementa tu experiencia con especialidades
                        dulces y bebidas regionales.
                    </p>

                </div>

                <div class="aquatic-grid">

                    @foreach ($especialidades as $especialidad)

                        <article class="aquatic-card">

                            <div class="aquatic-card-media">

                                <div class="gastronomia-placeholder"
                                     data-image="{{ $especialidad['imagen'] }}"
                                     role="img"
                                     aria-label="{{ $especialidad['nombre'] }}">

                                    <span>{{ $especialidad['nombre'] }}</span>

                                </div>

                            </div>

                            <div class="aquatic-card-body">

                                <span class="card-kicker">
                                    {{ $especialidad['categoria'] }}
                                </span>

                                <h4>{{ $especialidad['nombre'] }}</h4>

                                <p>{{ $especialidad['descripcion'] }}</p>

                            </div>

                        </article>

                    @endforeach

                </div>
            </div>
        </section>

        <!-- 7. Recomendaciones gastronómicas -->

        <section class="guide-section" id="recomendaciones">

            <div class="section-shell">

                <span class="section-eyebrow eyebrow--light">
                    Turismo responsable
                </span>

                <h2 class="section-title title--light">
                    Disfruta cada sabor
                </h2>

                <p class="section-subtitle gastronomia-text-light">
                    Recomendaciones para disfrutar tu experiencia
                    gastronómica en Bacalar.
                </p>

                <ul class="guide-tips">

                    <li>Apoya a los pequeños negocios y productores locales.</li>

                    <li>Prueba los platillos tradicionales de la región.</li>

                    <li>Consulta los precios y horarios antes de visitar un establecimiento.</li>

                    <li>Informa al personal si tienes alguna alergia alimentaria.</li>

                    <li>Evita desperdiciar alimentos y utilizar plásticos innecesarios.</li>

                </ul>

                <a href="#platillos" class="btn-bacalar btn-bacalar--teal">
                    Explorar platillos
                    <span class="btn-icon">→</span>
                </a>

            </div>
        </section>

    </main>

    <!-- ==================================================
         8. PIE DE PÁGINA
    =================================================== -->

    <footer class="site-footer">

        <div class="section-shell">

            <div class="footer-top">

                <div>
                    <p class="footer-brand">Bacalar</p>
                    <p class="footer-tagline">Pueblo Mágico</p>
                    <p class="footer-lema">
                        Siete colores, una historia viva.
                    </p>
                </div>

                <div class="footer-action">

                    <p class="footer-cta-text">
                        Sigue descubriendo la magia de Bacalar.
                    </p>

                    <a href="{{ route('home') }}"
                       class="btn-bacalar btn-bacalar--teal">
                        Volver al inicio
                        <span class="btn-icon">→</span>
                    </a>

                </div>
            </div>

            <hr class="footer-divider">

            <div class="footer-bottom">

               <div class="footer-legal">

                    <span>
                        © <span id="footer-year">2026</span>
                        Bacalar Tourism.
                    </span>

                    <span>
                        Proyecto realizado por estudiantes de la
                        Universidad Politécnica de Bacalar.
                    </span>

                    <!-- Créditos y licencias de las fotografías -->
                    <a href="href="{{ asset('img/gastronomia/creditos.html') }}"
                    class="gastronomia-footer-credits"
                    target="_blank"
                    rel="noopener noreferrer">
                        Créditos y licencias de imágenes
                    </a>

                </div>

            </div>
        </div>
    </footer>

    <!-- ==================================================
         9. MODALES INFORMATIVOS DE PLATILLOS
    =================================================== -->

    @foreach ($platillos as $platillo)

        <div class="modal fade site-modal"
             id="modal-{{ $platillo['id'] }}"
             tabindex="-1"
             aria-labelledby="titulo-{{ $platillo['id'] }}"
             aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <button type="button"
                            class="site-modal-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar">
                        &times;
                    </button>

                    <div class="modal-body">

                        <div class="site-modal-grid">

                            <div class="site-modal-media">

                                <div class="gastronomia-placeholder"
                                     data-image="{{ $platillo['imagen'] }}"
                                     role="img"
                                     aria-label="{{ $platillo['nombre'] }}">

                                    <span>{{ $platillo['nombre'] }}</span>

                                </div>

                            </div>

                            <div class="site-modal-content">

                                <span class="section-eyebrow">
                                    {{ $platillo['categoria'] }}
                                </span>

                                <h2 id="titulo-{{ $platillo['id'] }}">
                                    {{ $platillo['nombre'] }}
                                </h2>

                                <div class="modal-block">

                                    <h3>Descripción</h3>

                                    <p>{{ $platillo['detalle'] }}</p>

                                </div>

                                <div class="modal-block">

                                    <h3>Ingredientes habituales</h3>

                                    <p>{{ $platillo['ingredientes'] }}</p>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endforeach

  
    <!-- ==================================================
         10. JAVASCRIPT
    =================================================== -->

    <!-- Bootstrap -->
    <script
        defer
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- JavaScript compartido del proyecto -->
    <script
        defer
        src="{{ asset('js/main.js') }}">
    </script>

    <!-- JavaScript exclusivo de Gastronomía -->
    <script
        defer
        src="{{ asset('js/gastronomia.js') }}"
        data-image-base="{{ asset('img/gastronomia') }}">
    </script>

</body>
</html>
