@php
  $pageData = \App\Support\SubpageRegistry::loadPageData('cultura-tradiciones', true);
  $sections = $pageData['sections'];
  $collections = $pageData['collections'];

  $heroSec = $sections->get('hero');
  $introSec = $sections->get('intro');
  $festSec = $sections->get('festividades');
  $patSec = $sections->get('patrimonio');

  $festividades = $collections['festividades'] ?? collect();
  $patrimonio = $collections['patrimonio'] ?? collect();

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
  <meta name="description" content="Historia maya, festividades y patrimonio cultural de Bacalar, Pueblo Mágico.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Birthstone+Bounce:wght@400;500&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  @if ($heroSec->is_visible)
  <header class="hero-section" id="hero" role="banner">
    <div class="hero-media-container" aria-hidden="true">
      <img src="{{ $resolveAsset($heroSec->content['bg_image'] ?? '', 'img/culture/culture-history.webp') }}" alt="{{ $heroSec->title }}" class="hero-bg-image">
      <div class="hero-overlay"></div>
    </div>

    <div class="container-bacalar hero-content">
      <div class="hero-top-bar">
        <div class="hero-brand-group">
          <img src="{{ asset('img/branding/logo-upb.png') }}" alt="Universidad Politécnica de Bacalar" class="hero-logo-upb" width="110" height="100">
          <img src="{{ asset('img/branding/line-separator.svg') }}" alt="" class="hero-divider" aria-hidden="true" width="12" height="60">
          <img src="{{ asset('img/branding/logo-pueblo-magico.png') }}" alt="Pueblo Mágico Bacalar" class="hero-logo-pm" width="100" height="95">
        </div>
      </div>

      <div class="hero-center-brand text-center text-white">
        @if (! empty($heroSec->eyebrow))
          <span class="section-eyebrow eyebrow--light d-inline-block mb-2">{{ $heroSec->eyebrow }}</span>
        @endif
        <h1 class="section-title title--light text-center" style="text-shadow: 0 3px 18px rgba(0,0,0,0.45);">{{ $heroSec->title }}</h1>
        @if (! empty($heroSec->subtitle))
          <p class="section-subtitle text-white-50 mx-auto mt-3" style="max-width: 680px; color: rgba(255,255,255,0.9) !important;">{{ $heroSec->subtitle }}</p>
        @endif
      </div>

      <div class="hero-bottom-action">
        <a href="#sec-nav" class="btn-hero-cta">
          <span>{{ $heroSec->content['cta_text'] ?? 'Explorar cultura' }}</span>
          <span class="cta-icon" aria-hidden="true"><img src="{{ asset('img/hero/arrow-right.svg') }}" alt="" width="16" height="16"></span>
        </a>
      </div>
    </div>
  </header>
  @endif

  <nav class="secondary-nav-section" id="sec-nav" aria-label="Navegación secundaria de Bacalar">
    <div class="container-bacalar secondary-nav-container">
      <div class="secondary-nav-scroll-wrapper" tabindex="0">
        <ul class="secondary-nav-list">
          <li class="secondary-nav-item"><a href="{{ route('home') }}" class="nav-link-sec">Inicio</a></li>
          @if ($introSec->is_visible)
            <li class="secondary-nav-item"><a href="#historia" class="nav-link-sec">Historia</a></li>
          @endif
          @if ($festSec->is_visible)
            <li class="secondary-nav-item"><a href="#festividades" class="nav-link-sec">Festividades</a></li>
          @endif
          @if ($patSec->is_visible)
            <li class="secondary-nav-item"><a href="#patrimonio" class="nav-link-sec">Patrimonio</a></li>
          @endif
          <li class="secondary-nav-item"><a href="{{ url('/pages/comunidades.html') }}" class="nav-link-sec">Comunidades</a></li>
          <li class="secondary-nav-item"><a href="{{ url('/pages/cultura-tradiciones.html') }}" class="nav-link-sec active" aria-current="page">Cultura y tradiciones</a></li>
          <li class="secondary-nav-item"><a href="{{ url('/pages/consejos-recomendaciones.html') }}" class="nav-link-sec">Consejos</a></li>
          <li class="secondary-nav-item"><a href="{{ url('/pages/gastronomia.html') }}" class="nav-link-sec">Gastronomía</a></li>
          <li class="secondary-nav-item"><a href="{{ url('/pages/actividades-recreativas.html') }}" class="nav-link-sec">Actividades recreativas</a></li>
          <li class="secondary-nav-item"><a href="{{ url('/pages/compras-souvenirs.html') }}" class="nav-link-sec">Compras</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main>

    @if ($introSec->is_visible)
    <section class="culture-section" id="historia">
      <div class="section-shell">
        <div class="culture-narrative">
          <div class="culture-copy">
            @if (! empty($introSec->eyebrow))
              <span class="section-eyebrow">{{ $introSec->eyebrow }}</span>
            @endif
            <h2 class="section-title">{{ $introSec->title }}</h2>
            @if (! empty($introSec->content['paragraph_1']))
              <p class="section-text">{{ $introSec->content['paragraph_1'] }}</p>
            @endif
            @if (! empty($introSec->content['paragraph_2']))
              <p class="section-text">{{ $introSec->content['paragraph_2'] }}</p>
            @endif
            @if (! empty($introSec->content['quote']))
              <blockquote class="culture-quote"><p>{{ $introSec->content['quote'] }}</p></blockquote>
            @endif
          </div>
          <figure class="culture-photo">
            <img src="{{ $resolveAsset($introSec->content['image'] ?? '', 'img/culture/culture-history.webp') }}" alt="{{ $introSec->title }}" class="img-fluid rounded-4 shadow" style="width: 100%; height: 100%; object-fit: cover;">
          </figure>
        </div>
      </div>
    </section>
    @endif

    @if ($festSec->is_visible)
    <section class="monuments-section" id="festividades">
      <div class="section-shell">
        <div class="section-heading">
          @if (! empty($festSec->eyebrow))
            <span class="section-eyebrow">{{ $festSec->eyebrow }}</span>
          @endif
          <h2 class="section-title">{{ $festSec->title }}</h2>
          @if (! empty($festSec->subtitle))
            <p class="section-subtitle">{{ $festSec->subtitle }}</p>
          @endif
        </div>

        <div class="monuments-grid">
          @foreach ($festividades as $fest)
            @php $modalId = 'modal-fest-' . ($fest->id ?? $loop->iteration); @endphp
            <article class="monument-card">
              <div class="monument-card-media">
                <img src="{{ $resolveAsset($fest->image_path, 'img/culture/fest-san-joaquin.webp') }}" alt="{{ $fest->title }}" style="width: 100%; height: 100%; object-fit: cover;">
              </div>
              <div class="monument-card-body">
                @if (! empty($fest->category))
                  <span class="card-kicker">{{ $fest->category }}</span>
                @endif
                <h3>{{ $fest->title }}</h3>
                <p>{{ $fest->subtitle }}</p>
                <button type="button" class="btn-card-link" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                  Conocer más <span>→</span>
                </button>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    @if ($patSec->is_visible)
    <section class="experiences-section" id="patrimonio">
      <div class="section-shell">
        <div class="section-heading">
          @if (! empty($patSec->eyebrow))
            <span class="section-eyebrow">{{ $patSec->eyebrow }}</span>
          @endif
          <h2 class="section-title">{{ $patSec->title }}</h2>
          @if (! empty($patSec->subtitle))
            <p class="section-subtitle">{{ $patSec->subtitle }}</p>
          @endif
        </div>

        <div class="aquatic-grid">
          @foreach ($patrimonio as $item)
            <article class="aquatic-card">
              <div class="aquatic-card-media">
                <img src="{{ $resolveAsset($item->image_path, 'img/monuments/monument-fuerte.webp') }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
              </div>
              <div class="aquatic-card-body">
                @if (! empty($item->category))
                  <span class="card-kicker">{{ $item->category }}</span>
                @endif
                <h4>{{ $item->title }}</h4>
                <p>{{ $item->description }}</p>
                @if (! empty($item->subtitle))
                  <p class="small text-muted mb-0 mt-1"><em>{{ $item->subtitle }}</em></p>
                @endif
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
    @endif

  </main>

  <footer class="site-footer" id="footer">
    <div class="section-shell">
      <div class="footer-top">
        <div class="footer-brand-block">
          <p class="footer-brand">Bacalar</p>
          <p class="footer-tagline">Pueblo Mágico</p>
          <p class="footer-lema">Siete colores, una historia <span class="script-accent">viva</span>.</p>
        </div>
        <div class="footer-action">
          <p class="footer-cta-text">Tu siguiente historia comienza frente a la laguna.</p>
          <a href="{{ route('home') }}" class="btn-bacalar btn-bacalar--light">
            Volver al inicio <span class="btn-icon" aria-hidden="true">→</span>
          </a>
        </div>
      </div>
      <hr class="footer-divider">
      <div class="footer-bottom">
        <div class="footer-legal">
          <p>© 2026 Bacalar Tourism. Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.</p>
          <p>Bacalar, Quintana Roo, México.</p>
        </div>
      </div>
    </div>
  </footer>

  @foreach ($festividades as $fest)
    @php
      $modalId = 'modal-fest-' . ($fest->id ?? $loop->iteration);
      $modalImg = ! empty($fest->meta['modal_imagen'])
        ? $resolveAsset($fest->meta['modal_imagen'], 'img/culture/fest-san-joaquin.webp')
        : $resolveAsset($fest->image_path, 'img/culture/fest-san-joaquin.webp');
    @endphp
    <div class="modal fade site-modal" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <button type="button" class="site-modal-close" data-bs-dismiss="modal" aria-label="Cerrar">&times;</button>
          <div class="modal-body">
            <div class="site-modal-grid">
              <div class="site-modal-media">
                <img src="{{ $modalImg }}" alt="{{ $fest->title }}" style="width: 100%; height: 100%; object-fit: cover;">
              </div>
              <div class="site-modal-content">
                @if (! empty($fest->category))
                  <span class="section-eyebrow">{{ $fest->category }}</span>
                @endif
                <h2>{{ $fest->title }}</h2>
                <div class="modal-block">
                  <h3>Descripción</h3>
                  <p>{{ $fest->description ?: $fest->subtitle }}</p>
                </div>
                @if (! empty($fest->meta['ubicacion']))
                  <div class="modal-block">
                    <h3>Sede / Lugar</h3>
                    <p>{{ $fest->meta['ubicacion'] }}</p>
                  </div>
                @endif
                @if (! empty($fest->meta['actividades']))
                  <div class="modal-block">
                    <h3>Actividades destacadas</h3>
                    <p>{{ $fest->meta['actividades'] }}</p>
                  </div>
                @endif
              </div>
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
