@php
  $pageData = \App\Support\SubpageRegistry::loadPageData('consejos-recomendaciones', true);
  $sections = $pageData['sections'];
  $collections = $pageData['collections'];

  $heroSec = $sections->get('hero');
  $recSec = $sections->get('recomendaciones');
  $emergSec = $sections->get('emergencias');
  $condSec = $sections->get('conducta');

  $recomendaciones = $collections['recomendaciones'] ?? collect();
  $emergencias = $collections['emergencias'] ?? collect();
  $conducta = $collections['conducta'] ?? collect();

  $conductaHalf = (int) ceil($conducta->count() / 2);
  $conductaLeft = $conducta->slice(0, $conductaHalf)->values();
  $conductaRight = $conducta->slice($conductaHalf)->values();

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
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>{{ $heroSec->title }} — Bacalar Tourism | Pueblo Mágico</title>
  <meta name="description" content="Guía de consejos, recomendaciones de viaje, directorio de emergencias y código de conducta del visitante en Bacalar, Quintana Roo.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  <link rel="stylesheet" href="{{ asset('css/css_consejos_recomendaciones/consejos.css') }}">
  <style>
    .quick-tip-badge {
      font-size: 0.68rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #0369a1;
      background: #e0f2fe;
      padding: 0.16rem 0.55rem;
      border-radius: 999px;
      margin-bottom: 0.45rem;
    }
    .emergency-subtitle {
      color: rgba(255, 255, 255, 0.8);
      max-width: 680px;
      margin: -0.75rem auto 2rem;
      font-size: 0.96rem;
    }
    .emergency-service-wrap {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .emergency-service-top {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.55rem;
    }
    .emergency-cat-badge {
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.18rem 0.6rem;
      border-radius: 999px;
      background: #e0f2fe;
      color: #0b2545;
    }
    .emergency-note {
      font-size: 0.84rem;
      color: #5f7487;
      margin: 0;
    }
    .conduct-subtitle {
      color: #5f7487;
      max-width: 680px;
      margin: -0.75rem auto 2rem;
      font-size: 0.95rem;
    }
    .conduct-body {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .conduct-cat-badge {
      align-self: flex-start;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #0b2545;
      background: #e6f6f2;
      padding: 0.15rem 0.55rem;
      border-radius: 999px;
    }
  </style>
</head>
<body>

  @if ($heroSec->is_visible)
  <header class="hero-consejos" id="hero-consejos" role="banner">
    <img src="{{ $resolveAsset($heroSec->content['bg_image'] ?? '', 'img/img_consejos_recomendaciones/img_consejos/Inicio_1.png') }}"
         alt="{{ $heroSec->content['hero_alt'] ?? 'Vista panorámica de Bacalar para Consejos y Recomendaciones' }}"
         class="hero-consejos-bg"
         onerror="this.style.display='none';">

    <div class="hero-consejos-overlay"></div>

    <div class="hero-top-bar">
      <div class="hero-brand-group">
        <img src="{{ asset('img/branding/logo-upb.png') }}" alt="Universidad Politécnica de Bacalar" class="hero-logo-upb" width="110" height="100" onerror="this.style.display='none';">
        <img src="{{ asset('img/branding/line-separator.svg') }}" alt="" class="hero-divider" aria-hidden="true" width="12" height="60">
        <img src="{{ asset('img/branding/logo-pueblo-magico.png') }}" alt="Pueblo Mágico Bacalar" class="hero-logo-pm" width="100" height="95" onerror="this.style.display='none';">
      </div>
    </div>

    <div class="container hero-consejos-center text-center">
      <h1 class="section-title title--light text-center" style="text-shadow: 2px 2px #000000;">{{ $heroSec->title }}</h1>
      @if (! empty($heroSec->subtitle))
        <p class="mt-3 mb-0 mx-auto" style="max-width: 680px; color: rgba(255,255,255,0.92); font-size: 1.05rem;">{{ $heroSec->subtitle }}</p>
      @endif
    </div>
  </header>
  @endif

  <nav class="secondary-nav-section" id="sec-nav" aria-label="Navegación secundaria de Bacalar">
    <div class="container-bacalar secondary-nav-container">
      <div class="secondary-nav-scroll-wrapper" tabindex="0" role="region" aria-label="Enlaces de navegación">
        <ul class="secondary-nav-list" role="menubar">
          <li class="secondary-nav-item" role="none"><a href="{{ route('home') }}" class="nav-link-sec" role="menuitem">Inicio</a></li>
          @if ($recSec->is_visible)
            <li class="secondary-nav-item" role="none"><a href="#recomendaciones-rapidas" class="nav-link-sec" role="menuitem">Recomendaciones</a></li>
          @endif
          @if ($emergSec->is_visible)
            <li class="secondary-nav-item" role="none"><a href="#emergencias" class="nav-link-sec" role="menuitem">Emergencias</a></li>
          @endif
          @if ($condSec->is_visible)
            <li class="secondary-nav-item" role="none"><a href="#codigo-conducta" class="nav-link-sec" role="menuitem">Código de conducta</a></li>
          @endif
          <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/comunidades.html') }}" class="nav-link-sec" role="menuitem">Comunidades</a></li>
          <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/cultura-tradiciones.html') }}" class="nav-link-sec" role="menuitem">Cultura y tradiciones</a></li>
          <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/consejos-recomendaciones.html') }}" class="nav-link-sec active" aria-current="page" role="menuitem">Consejos</a></li>
          <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/gastronomia.html') }}" class="nav-link-sec" role="menuitem">Gastronomía</a></li>
          <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/actividades-recreativas.html') }}" class="nav-link-sec" role="menuitem">Actividades recreativas</a></li>
          <li class="secondary-nav-item" role="none"><a href="{{ url('/pages/compras-souvenirs.html') }}" class="nav-link-sec" role="menuitem">Compras</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main>

    @if ($recSec->is_visible)
    <section class="tips-cards-section py-5" id="recomendaciones-rapidas" aria-label="{{ $recSec->title ?: 'Recomendaciones clave para viajar a Bacalar' }}">
      <div class="container">
        @if (! empty($recSec->title) || ! empty($recSec->subtitle))
          <div class="text-center mb-4">
            @if (! empty($recSec->title))
              <h2 class="conduct-heading mb-2">{{ $recSec->title }}</h2>
            @endif
            @if (! empty($recSec->subtitle))
              <p class="mb-0" style="color: #5f7487;">{{ $recSec->subtitle }}</p>
            @endif
          </div>
        @endif

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-6 g-3 justify-content-center">
          @foreach ($recomendaciones as $tip)
            <div class="col">
              <article class="quick-tip-card h-100">
                <div class="quick-tip-icon">
                  <i class="bi {{ $tip->meta['icon'] ?? 'bi-info-circle-fill' }}" aria-hidden="true"></i>
                </div>
                @if (! empty($tip->category))
                  <span class="quick-tip-badge">{{ $tip->category }}</span>
                @endif
                <h2 class="quick-tip-title">{{ $tip->title }}</h2>
                <p class="quick-tip-text">{{ $tip->description }}</p>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    @if ($emergSec->is_visible)
    <section class="emergency-section py-5" id="emergencias" aria-labelledby="emergencias-title">
      <div class="container">
        <h2 class="emergency-heading text-center mb-4" id="emergencias-title">
          {{ $emergSec->title }}
        </h2>
        @if (! empty($emergSec->subtitle))
          <p class="emergency-subtitle text-center">{{ $emergSec->subtitle }}</p>
        @endif

        <div class="emergency-list mx-auto">
          @foreach ($emergencias as $service)
            @php
              $telHref = trim((string) ($service->link_url ?? ''));
              if ($telHref === '') {
                $telHref = 'tel:' . preg_replace('/[^0-9+]/', '', (string) $service->subtitle);
              }
            @endphp
            <div class="emergency-row">
              <div class="emergency-service-wrap">
                <div class="emergency-service-top">
                  <span class="emergency-service">{{ $loop->iteration }}.-{{ $service->title }}:</span>
                  @if (! empty($service->category))
                    <span class="emergency-cat-badge">{{ $service->category }}</span>
                  @endif
                </div>
                @if (! empty($service->description))
                  <p class="emergency-note">{{ $service->description }}</p>
                @endif
              </div>
              <a href="{{ $telHref }}" class="emergency-phone">{{ $service->subtitle }}</a>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    @if ($condSec->is_visible)
    <section class="conduct-section py-5" id="codigo-conducta" aria-labelledby="conducta-title">
      <div class="container">
        <div class="conduct-frame">
          <h2 class="conduct-heading text-center mb-4" id="conducta-title">
            {{ $condSec->title }}
          </h2>
          @if (! empty($condSec->subtitle))
            <p class="conduct-subtitle text-center">{{ $condSec->subtitle }}</p>
          @endif

          <div class="row g-3">
            <div class="col-lg-6 d-flex flex-column gap-3">
              @foreach ($conductaLeft as $rule)
                <article class="conduct-card">
                  <div class="conduct-icon-box">
                    <img src="{{ $resolveAsset($rule->image_path, 'img/img_consejos_recomendaciones/img_consejos/conducta-1.webp') }}" alt="{{ $rule->meta['alt'] ?? $rule->title }}" class="conduct-img" onerror="this.style.display='none';">
                  </div>
                  <div class="conduct-body">
                    @if (! empty($rule->category))
                      <span class="conduct-cat-badge">{{ $rule->category }}</span>
                    @endif
                    <p class="conduct-text">{{ $loop->iteration }}.-{{ $rule->title }}</p>
                  </div>
                </article>
              @endforeach
            </div>

            <div class="col-lg-6 d-flex flex-column gap-3">
              @foreach ($conductaRight as $rule)
                <article class="conduct-card">
                  <div class="conduct-icon-box">
                    <img src="{{ $resolveAsset($rule->image_path, 'img/img_consejos_recomendaciones/img_consejos/conducta-6.webp') }}" alt="{{ $rule->meta['alt'] ?? $rule->title }}" class="conduct-img" onerror="this.style.display='none';">
                  </div>
                  <div class="conduct-body">
                    @if (! empty($rule->category))
                      <span class="conduct-cat-badge">{{ $rule->category }}</span>
                    @endif
                    <p class="conduct-text">{{ $conductaHalf + $loop->iteration }}.-{{ $rule->title }}</p>
                  </div>
                </article>
              @endforeach
            </div>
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
          <a href="{{ route('home') }}" class="btn-bacalar btn-bacalar--light">
            Descubrir Bacalar
            <span class="btn-icon" aria-hidden="true">→</span>
          </a>
        </div>
      </div>

      <hr class="footer-divider">

      <div class="footer-bottom">
        <ul class="footer-social" aria-label="Redes sociales de Bacalar Tourism">
          <li><a href="#" class="footer-social-link" aria-label="Instagram de Bacalar Tourism"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
          <li><a href="#" class="footer-social-link" aria-label="X de Bacalar Tourism"><i class="bi bi-twitter-x" aria-hidden="true"></i></a></li>
        </ul>

        <div class="footer-legal">
          <p>© <span id="footer-year">2026</span> Bacalar Tourism. Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.</p>
          <p>Bacalar, Quintana Roo, México.</p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
