@php
    $pageData = \App\Support\SubpageRegistry::loadPageData('actividades-recreativas', true);
    $sections = $pageData['sections'];
    $collections = $pageData['collections'];

    $heroSec = $sections->get('hero');
    $actSec = $sections->get('actividades');
    $actividades = $collections['actividades'] ?? collect();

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
    <title>{{ $heroSec->title }} | Bacalar</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- CSS del proyecto -->
    <link rel="stylesheet" href="{{ asset('css/css_actividades_recreativas/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/css_actividades_recreativas/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/css_actividades_recreativas/pending.css') }}">
    <link rel="stylesheet" href="{{ asset('css/css_actividades_recreativas/responsive.css') }}">
</head>
<body>
    @if ($heroSec->is_visible)
    <header class="hero-section" id="hero">
        <div class="hero-media-container">
            <img src="{{ $resolveAsset($heroSec->content['bg_image'] ?? '', 'img/imagens_actividades_recreativas/hero_A-R/hero-actividades-recreativas.webp') }}" alt="{{ $heroSec->content['hero_alt'] ?? $heroSec->title }}">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content container-bacalar">
            <div class="hero-center-brand">
                <h1 class="section-title title--light text-center" style="text-shadow: 2px 2px #000000;">
                    {{ $heroSec->title }}
                </h1>
            </div>
        </div>
    </header>
    @endif

    <nav class="secondary-nav-section" id="sec-nav" aria-label="Navegación secundaria de secciones de Bacalar">
        <div class="container-bacalar secondary-nav-container">
            <div class="secondary-nav-scroll-wrapper" tabindex="0" role="region" aria-label="Enlaces de navegación con desplazamiento horizontal">
                <ul class="secondary-nav-list" role="menubar">
                    <li class="secondary-nav-item" role="none"><a href="{{ route('home') }}" class="nav-link-sec" role="menuitem">Inicio</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ route('home') }}#naturaleza" class="nav-link-sec" role="menuitem">Naturaleza</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ route('home') }}#cultura" class="nav-link-sec" role="menuitem">Historia</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ route('home') }}#monumentos" class="nav-link-sec" role="menuitem">Monumentos</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/comunidades.html') }}" class="nav-link-sec" role="menuitem">Comunidades</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/cultura-tradiciones.html') }}" class="nav-link-sec" role="menuitem">Cultura y tradiciones</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ route('home') }}#naturaleza" class="nav-link-sec" role="menuitem">Atractivos</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/consejos-recomendaciones.html') }}" class="nav-link-sec" role="menuitem">Consejos</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/gastronomia.html') }}" class="nav-link-sec" role="menuitem">Gastronomía</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/actividades-recreativas.html') }}" class="nav-link-sec active" role="menuitem">Actividades recreativas</a></li>
                    <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/compras-souvenirs.html') }}" class="nav-link-sec" role="menuitem">Compras</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @if ($actSec->is_visible)
        <section class="experiences-section">
            <div class="section-shell">
                <div class="section-heading">
                    @if (! empty($actSec->eyebrow))
                        <div class="section-eyebrow">{{ $actSec->eyebrow }}</div>
                    @endif
                    <h2 class="section-title">{{ $actSec->title }}</h2>
                </div>

                <div class="container py-5">
                    <div class="row justify-content-center g-4">
                        @foreach ($actividades as $act)
                            @php $modalId = 'modalActividad-' . ($act->id ?? $loop->iteration); @endphp
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="tour-card">
                                    <div class="tour-image">
                                        <img src="{{ $resolveAsset($act->image_path, 'img/imagens_actividades_recreativas/cart_A-R/Cart-1.webp') }}" alt="{{ $act->title }}">
                                    </div>
                                    <div class="tour-content">
                                        <h2 class="tour-title">{{ $act->title }}</h2>
                                        <p class="tour-description">{{ $act->subtitle }}</p>
                                        <button type="button" class="tour-button" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}"> ↗ </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
    </main>

    <footer class="site-footer" id="footer" aria-labelledby="footer-brand">
        <div class="section-shell">
            <div class="footer-top">
                <div class="footer-brand-block">
                    <p class="footer-brand" id="footer-brand">Bacalar</p>
                    <p class="footer-tagline">Pueblo Mágico</p>
                    <p class="footer-lema">Siete colores, una historia <span class="script-accent">viva</span>.</p>
                </div>
                <div class="footer-action">
                    <p class="footer-cta-text">Tu siguiente historia comienza frente a la laguna.</p>
                    <a href="#hero" class="btn-bacalar btn-bacalar--light">
                        Descubrir Bacalar
                        <span class="btn-icon" aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <ul class="footer-social" aria-label="Redes sociales de Bacalar Tourism">
                    <li>
                        <a href="#" class="footer-social-link" aria-label="Instagram de Bacalar Tourism">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <path d="M17.5 6.5h.01"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-social-link" aria-label="X de Bacalar Tourism">
                            <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor" aria-hidden="true">
                                <path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.4 22H3.3l7.3-8.4L2.8 2h6.4l4.4 5.8L18.9 2zm-1.1 18.1h1.7L8.2 3.8H6.4l11.4 16.3z"/>
                            </svg>
                        </a>
                    </li>
                </ul>

                <div class="footer-legal">
                    <p>© <span id="footer-year">2026</span> Bacalar Tourism. Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.</p>
                    <p>Bacalar, Quintana Roo, México.</p>
                </div>
            </div>
        </div>
    </footer>

    @foreach ($actividades as $act)
        @php
            $modalId = 'modalActividad-' . ($act->id ?? $loop->iteration);
            $bgClass = $act->meta['modal_clase'] ?? ('modal-fondo-' . ((($loop->index) % 6) + 1));
            $customModalImg = ! empty($act->meta['modal_imagen'])
                ? $resolveAsset($act->meta['modal_imagen'])
                : '';
            $modalHeading = ! empty($act->meta['modal_titulo']) ? $act->meta['modal_titulo'] : $act->title;
        @endphp
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl modal-turistico-dialog">
                <div class="modal-content modal-turistico {{ $bgClass }}" @if ($customModalImg !== '') style="background-image: linear-gradient(rgba(8,22,40,0.68), rgba(8,22,40,0.82)), url('{{ $customModalImg }}'); background-size: cover; background-position: center;" @endif>
                    <div class="modal-turistico-contenido">
                        <div class="modal-informacion">
                            <h2>{{ mb_strtoupper($modalHeading) }}</h2>
                            <p>{{ $act->description ?: $act->subtitle }}</p>
                            <div class="modal-datos">
                                <div class="modal-dato">
                                    <i class="bi bi-calendar3"></i>
                                    <div><h3>{{ $actSec->content['label_fecha'] ?? 'Fecha' }}</h3><p>{{ $act->meta['fecha'] ?? 'Todo el año' }}</p></div>
                                </div>
                                <div class="modal-dato">
                                    <i class="bi bi-geo-alt"></i>
                                    <div><h3>{{ $actSec->content['label_lugar'] ?? 'Lugar' }}</h3><p>{{ $act->meta['lugar'] ?? 'Laguna de Bacalar' }}</p></div>
                                </div>
                                <div class="modal-dato">
                                    <i class="bi bi-people"></i>
                                    <div><h3>{{ $actSec->content['label_participantes'] ?? 'Participantes' }}</h3><p>{{ $act->meta['participantes'] ?? 'Familias y grupos' }}</p></div>
                                </div>
                                <div class="modal-dato">
                                    <i class="bi bi-stars"></i>
                                    <div><h3>{{ $actSec->content['label_tipo'] ?? 'Tipo de actividad' }}</h3><p>{{ $act->meta['tipo_actividad'] ?? 'Recreativa y turística' }}</p></div>
                                </div>
                            </div>
                            <button class="modal-regresar" data-bs-dismiss="modal">
                                <i class="bi bi-arrow-left"></i> Regresar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
