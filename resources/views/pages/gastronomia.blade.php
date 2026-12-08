@php
    $pageData = \App\Support\SubpageRegistry::loadPageData('gastronomia', true);
    $sections = $pageData['sections'];
    $collections = $pageData['collections'];

    $heroSec = $sections->get('hero');
    $tradSec = $sections->get('tradicion');
    $platSec = $sections->get('platillos');
    $restSec = $sections->get('restaurantes');
    $bebSec = $sections->get('bebidas');
    $recSec = $sections->get('recomendaciones');

    $platillos = $collections['platillos'] ?? collect();
    $restaurantes = $collections['restaurantes'] ?? collect();
    $especialidades = $collections['bebidas'] ?? collect();
    $recomendaciones = $collections['recomendaciones'] ?? collect();

    $filterLabels = [
        'tradicional' => 'Cocina tradicional',
        'mariscos' => 'Mariscos',
        'cafeterias' => 'Cafeterías',
        'antojitos' => 'Antojitos',
        'internacional' => 'Cocina internacional',
    ];
    $activeFilters = $restaurantes->pluck('category')->filter()->unique()->values();

    $resolveAsset = function (?string $path, string $fallback = '') {
        $p = trim((string) ($path ?: $fallback));
        if ($p === '') return '';
        if (\Illuminate\Support\Str::startsWith($p, ['http://', 'https://', '/', 'data:'])) {
            return $p;
        }
        return asset($p);
    };
@endphp
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heroSec->title }} | Bacalar Tourism</title>
    <meta name="description" content="Descubre la gastronomía, los sabores y la cocina tradicional de Bacalar.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <link
        rel="preload"
        as="style"
        href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap"
        onload="this.onload=null;this.rel='stylesheet'"
    >
    <noscript>
        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap"
        >
    </noscript>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gastronomia.css') }}">
</head>

<body class="gastronomia-page">

    @if ($heroSec->is_visible)
    <header class="hero-section gastronomia-hero" id="hero">
        <div class="hero-media-container">
            <img
                src="{{ $resolveAsset($heroSec->content['bg_image'] ?? '', 'img/gastronomia/hero-gastronomia.webp') }}"
                alt="Preparación tradicional de alimentos"
                class="hero-bg-image"
                fetchpriority="high"
                loading="eager"
            >
            <div class="hero-overlay"></div>
        </div>
        <div class="container-bacalar hero-content">
            <div class="hero-top-bar">
                <div class="hero-brand-group">
                    <img src="{{ asset('img/gastronomia/logo-upb.webp') }}" alt="Universidad Politécnica de Bacalar" class="hero-logo-upb">
                    <img src="{{ asset('img/branding/line-separator.svg') }}" alt="" class="hero-divider">
                    <img src="{{ asset('img/gastronomia/logo-pueblo-magico.webp') }}" alt="Pueblo Mágico" class="hero-logo-pm">
                </div>
            </div>

            <div class="hero-center-brand gastronomia-hero-copy">
                @if (! empty($heroSec->eyebrow))
                    <span class="gastronomia-kicker">{{ $heroSec->eyebrow }}</span>
                @endif
                <h1>{{ $heroSec->title }}</h1>
                @if (! empty($heroSec->subtitle))
                    <p>{{ $heroSec->subtitle }}</p>
                @endif
            </div>

            <div class="hero-bottom-action">
                <a href="#sec-nav" class="btn-hero-cta">
                    <span>{{ $heroSec->content['cta_text'] ?? 'Explorar gastronomía' }}</span>
                    <span class="cta-icon"><img src="{{ asset('img/hero/arrow-right.svg') }}" alt=""></span>
                </a>
            </div>
        </div>
    </header>
    @endif

    <nav class="secondary-nav-section" id="sec-nav" aria-label="Navegación gastronómica">
        <div class="container-bacalar secondary-nav-container">
            <div class="secondary-nav-scroll-wrapper">
                <ul class="secondary-nav-list">
                    <li class="secondary-nav-item"><a href="{{ route('home') }}" class="nav-link-sec">Inicio</a></li>
                    @if ($tradSec->is_visible)
                        <li class="secondary-nav-item"><a href="#tradicion" class="nav-link-sec" data-spy="tradicion">Tradición</a></li>
                    @endif
                    @if ($platSec->is_visible)
                        <li class="secondary-nav-item"><a href="#platillos" class="nav-link-sec" data-spy="platillos">Platillos típicos</a></li>
                    @endif
                    @if ($restSec->is_visible)
                        <li class="secondary-nav-item"><a href="#restaurantes" class="nav-link-sec" data-spy="restaurantes">Dónde comer</a></li>
                    @endif
                    @if ($bebSec->is_visible)
                        <li class="secondary-nav-item"><a href="#bebidas" class="nav-link-sec" data-spy="bebidas">Bebidas y postres</a></li>
                    @endif
                    @if ($recSec->is_visible)
                        <li class="secondary-nav-item"><a href="#recomendaciones" class="nav-link-sec" data-spy="recomendaciones">Recomendaciones</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main>

        @if ($tradSec->is_visible)
        <section class="culture-section" id="tradicion">
            <div class="section-shell">
                <div class="culture-narrative gastronomia-intro">
                    <div class="culture-copy">
                        @if (! empty($tradSec->eyebrow))
                            <span class="section-eyebrow">{{ $tradSec->eyebrow }}</span>
                        @endif
                        <h2 class="section-title">{{ $tradSec->title }}</h2>
                        @if (! empty($tradSec->content['paragraph_1']))
                            <p class="section-text">{{ $tradSec->content['paragraph_1'] }}</p>
                        @endif
                        @if (! empty($tradSec->content['paragraph_2']))
                            <p class="section-text">{{ $tradSec->content['paragraph_2'] }}</p>
                        @endif
                        @if (! empty($tradSec->content['quote']))
                            <blockquote class="culture-quote"><p>{{ $tradSec->content['quote'] }}</p></blockquote>
                        @endif
                    </div>

                    <figure class="culture-photo">
                        <div class="gastronomia-placeholder"
                             data-image="{{ $tradSec->content['image'] ?? 'tradicion.webp' }}"
                             role="img"
                             aria-label="{{ $tradSec->content['image_caption'] ?? 'Cocina tradicional de la región' }}">
                            <span>{{ $tradSec->content['image_caption'] ?? 'Cocina regional' }}</span>
                        </div>
                    </figure>
                </div>
            </div>
        </section>
        @endif

        @if ($platSec->is_visible)
        <section class="monuments-section gastronomia-platillos" id="platillos">
            <div class="section-shell">
                <div class="section-heading">
                    @if (! empty($platSec->eyebrow))
                        <span class="section-eyebrow">{{ $platSec->eyebrow }}</span>
                    @endif
                    <h2 class="section-title">{{ $platSec->title }}</h2>
                    @if (! empty($platSec->subtitle))
                        <p class="section-subtitle">{{ $platSec->subtitle }}</p>
                    @endif
                </div>

                <div class="monuments-grid">
                    @foreach ($platillos as $platillo)
                        @php $modalKey = $platillo->slug ?: ('platillo-' . ($platillo->id ?? $loop->iteration)); @endphp
                        <article class="monument-card">
                            <div class="monument-card-media">
                                <div class="gastronomia-placeholder"
                                     data-image="{{ $platillo->image_path ?: 'cochinita-pibil.webp' }}"
                                     role="img"
                                     aria-label="{{ $platillo->title }}">
                                    <span>{{ $platillo->title }}</span>
                                </div>
                            </div>

                            <div class="monument-card-body">
                                @if (! empty($platillo->category))
                                    <span class="card-kicker">{{ $platillo->category }}</span>
                                @endif
                                <h3>{{ $platillo->title }}</h3>
                                <p>{{ $platillo->subtitle }}</p>
                                <button type="button"
                                        class="btn-card-link"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-{{ $modalKey }}">
                                    Conocer más <span>→</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        @if ($restSec->is_visible)
        <section class="nature-section" id="restaurantes">
            <div class="section-shell">
                <div class="section-heading">
                    @if (! empty($restSec->eyebrow))
                        <span class="section-eyebrow eyebrow--light">{{ $restSec->eyebrow }}</span>
                    @endif
                    <h2 class="section-title title--light">{{ $restSec->title }}</h2>
                    @if (! empty($restSec->subtitle))
                        <p class="section-subtitle gastronomia-text-light">{{ $restSec->subtitle }}</p>
                    @endif
                </div>

                <div class="gastronomia-filtros" role="group" aria-label="Filtrar opciones gastronómicas">
                    <button type="button" class="filtro-btn active" data-filter="todos" aria-pressed="true">Todos</button>
                    @foreach ($activeFilters as $catKey)
                        <button type="button" class="filtro-btn" data-filter="{{ $catKey }}" aria-pressed="false">
                            {{ $filterLabels[$catKey] ?? ucfirst($catKey) }}
                        </button>
                    @endforeach
                </div>

                <div class="cenote-grid" id="restaurantes-grid">
                    @foreach ($restaurantes as $rest)
                        <article class="media-card cenote-card" data-category="{{ $rest->category ?: 'tradicional' }}">
                            <div class="gastronomia-placeholder" data-image="{{ $rest->image_path ?: 'cocina-tradicional.webp' }}" aria-hidden="true"></div>
                            <div class="media-card-overlay"></div>
                            <div class="media-card-content">
                                @if (! empty($rest->subtitle))
                                    <span class="media-card-tag">{{ $rest->subtitle }}</span>
                                @endif
                                <h3>{{ $rest->title }}</h3>
                                <p>{{ $rest->description }}</p>
                                @if (! empty($rest->link_url))
                                    <a class="gastronomia-map-link" href="{{ $rest->link_url }}" target="_blank" rel="noopener noreferrer">
                                        {{ ! empty($rest->meta['link_label']) ? $rest->meta['link_label'] : 'Buscar lugares →' }}
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        @if ($bebSec->is_visible)
        <section class="experiences-section" id="bebidas">
            <div class="section-shell">
                <div class="section-heading">
                    @if (! empty($bebSec->eyebrow))
                        <span class="section-eyebrow">{{ $bebSec->eyebrow }}</span>
                    @endif
                    <h2 class="section-title">{{ $bebSec->title }}</h2>
                    @if (! empty($bebSec->subtitle))
                        <p class="section-subtitle">{{ $bebSec->subtitle }}</p>
                    @endif
                </div>

                <div class="aquatic-grid">
                    @foreach ($especialidades as $especialidad)
                        <article class="aquatic-card">
                            <div class="aquatic-card-media">
                                <div class="gastronomia-placeholder"
                                     data-image="{{ $especialidad->image_path ?: 'pozol.webp' }}"
                                     role="img"
                                     aria-label="{{ $especialidad->title }}">
                                    <span>{{ $especialidad->title }}</span>
                                </div>
                            </div>
                            <div class="aquatic-card-body">
                                @if (! empty($especialidad->category))
                                    <span class="card-kicker">{{ $especialidad->category }}</span>
                                @endif
                                <h4>{{ $especialidad->title }}</h4>
                                <p>{{ $especialidad->description }}</p>
                                @if (! empty($especialidad->subtitle))
                                    <p class="small text-muted mb-0 mt-1"><em>{{ $especialidad->subtitle }}</em></p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        @if ($recSec->is_visible)
        <section class="guide-section" id="recomendaciones">
            <div class="section-shell">
                @if (! empty($recSec->eyebrow))
                    <span class="section-eyebrow eyebrow--light">{{ $recSec->eyebrow }}</span>
                @endif
                <h2 class="section-title title--light">{{ $recSec->title }}</h2>
                @if (! empty($recSec->subtitle))
                    <p class="section-subtitle gastronomia-text-light">{{ $recSec->subtitle }}</p>
                @endif

                <ul class="guide-tips">
                    @foreach ($recomendaciones as $tip)
                        <li>{{ $tip->title }}</li>
                    @endforeach
                </ul>

                <a href="{{ $recSec->content['cta_href'] ?? '#platillos' }}" class="btn-bacalar btn-bacalar--teal">
                    {{ $recSec->content['cta_text'] ?? 'Explorar platillos' }}
                    <span class="btn-icon">→</span>
                </a>
            </div>
        </section>
        @endif

    </main>

    <footer class="site-footer">
        <div class="section-shell">
            <div class="footer-top">
                <div>
                    <p class="footer-brand">Bacalar</p>
                    <p class="footer-tagline">Pueblo Mágico</p>
                    <p class="footer-lema">Siete colores, una historia viva.</p>
                </div>

                <div class="footer-action">
                    <p class="footer-cta-text">Sigue descubriendo la magia de Bacalar.</p>
                    <a href="{{ route('home') }}" class="btn-bacalar btn-bacalar--teal">
                        Volver al inicio <span class="btn-icon">→</span>
                    </a>
                </div>
            </div>

            <hr class="footer-divider">

            <div class="footer-bottom">
                <div class="footer-legal">
                    <span>© <span id="footer-year">2026</span> Bacalar Tourism.</span>
                    <span>Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.</span>
                    <a href="{{ asset('img/gastronomia/creditos.html') }}"
                       class="gastronomia-footer-credits"
                       target="_blank"
                       rel="noopener noreferrer">
                        Créditos y licencias de imágenes
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @foreach ($platillos as $platillo)
        @php
            $modalKey = $platillo->slug ?: ('platillo-' . ($platillo->id ?? $loop->iteration));
            $modalImg = ! empty($platillo->meta['modal_imagen'])
                ? $platillo->meta['modal_imagen']
                : ($platillo->image_path ?: 'cochinita-pibil.webp');
        @endphp
        <div class="modal fade site-modal"
             id="modal-{{ $modalKey }}"
             tabindex="-1"
             aria-labelledby="titulo-{{ $modalKey }}"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="site-modal-close" data-bs-dismiss="modal" aria-label="Cerrar">&times;</button>
                    <div class="modal-body">
                        <div class="site-modal-grid">
                            <div class="site-modal-media">
                                <div class="gastronomia-placeholder"
                                     data-image="{{ $modalImg }}"
                                     role="img"
                                     aria-label="{{ $platillo->title }}">
                                    <span>{{ $platillo->title }}</span>
                                </div>
                            </div>
                            <div class="site-modal-content">
                                @if (! empty($platillo->category))
                                    <span class="section-eyebrow">{{ $platillo->category }}</span>
                                @endif
                                <h2 id="titulo-{{ $modalKey }}">{{ $platillo->title }}</h2>
                                <div class="modal-block">
                                    <h3>{{ $platSec->content['modal_label_desc'] ?? 'Descripción' }}</h3>
                                    <p>{{ $platillo->description ?: $platillo->subtitle }}</p>
                                </div>
                                @if (! empty($platillo->meta['ingredientes']))
                                    <div class="modal-block">
                                        <h3>{{ $platSec->content['modal_label_ing'] ?? 'Ingredientes habituales' }}</h3>
                                        <p>{{ $platillo->meta['ingredientes'] }}</p>
                                    </div>
                                @endif
                                @if (! empty($platillo->meta['origen']))
                                    <div class="modal-block">
                                        <h3>Recomendación</h3>
                                        <p>{{ $platillo->meta['origen'] }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="{{ asset('js/main.js') }}"></script>
    <script defer src="{{ asset('js/gastronomia.js') }}" data-image-base="{{ asset('img/gastronomia') }}"></script>

</body>
</html>
