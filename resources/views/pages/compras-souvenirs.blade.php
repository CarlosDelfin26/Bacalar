@php
  $pageData = \App\Support\SubpageRegistry::loadPageData('compras-souvenirs', true);
  $sections = $pageData['sections'];
  $collections = $pageData['collections'];

  $heroSec = $sections->get('hero');
  $catSec = $sections->get('catalogo');
  $souvenirs = $collections['souvenirs'] ?? collect();

  $resolveAsset = function (?string $path, string $fallback = '') {
    $p = trim((string) ($path ?: $fallback));
    if ($p === '') return '';
    if (\Illuminate\Support\Str::startsWith($p, ['http://', 'https://', '/', 'data:'])) {
      return $p;
    }
    return asset($p);
  };
@endphp
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heroSec->title }} — Bacalar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/compras-souvenirs.css') }}">
  </head>
  <body>

@if ($heroSec->is_visible)
<div class="position-relative overflow-hidden d-flex align-items-center" style="max-height: 82vh;">
  <div id="carouselExampleSlidesOnly" class="carousel slide w-100" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ $resolveAsset($heroSec->content['bg_image'] ?? '', 'img/compras_souvenirs/image_4a6cdc1.jpg') }}" class="d-block w-100" alt="{{ $heroSec->content['hero_alt'] ?? $heroSec->title }}">
      </div>
    </div>
  </div>

  <div class="position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
    <h1 class="display-1 text-white fw-normal" style="text-shadow: 2px 2px #000000; font-family: 'Cormorant Garamond', serif;">{{ $heroSec->title }}</h1>
  </div>
</div>
@endif

<nav class="navbar navbar-expand-lg navbar-dark py-3" style="background-color: #1e3d6b;">
  <div class="container-fluid justify-content-center">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarBacalar" aria-controls="navbarBacalar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarBacalar">
      <ul class="navbar-nav gap-lg-1 gap-xl-2 text-center align-items-center">
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ route('home') }}#galeria">Galería</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ route('home') }}#naturaleza">Naturaleza</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ route('home') }}#cultura">Historia</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ route('home') }}#monumentos">Monumentos</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ url('/pages/comunidades.html') }}">Comunidades</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ url('/pages/cultura-tradiciones.html') }}">Cultura y tradiciones</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ route('home') }}#naturaleza">Atractivos</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ url('/pages/consejos-recomendaciones.html') }}">Consejos</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ url('/pages/gastronomia.html') }}">Gastronomía</a></li>
        <li class="nav-item"><a class="nav-link text-white text-uppercase fw-semibold text-nowrap px-2 py-2" style="font-size: 0.72rem; letter-spacing: 0.4px;" href="{{ url('/pages/actividades-recreativas.html') }}">Actividades recreativas</a></li>
        <li class="nav-item"><a class="nav-link active text-uppercase fw-semibold text-nowrap px-2 py-2" style="color: #45c4b0; border-bottom: 2px solid #45c4b0; font-size: 0.72rem; letter-spacing: 0.4px;" aria-current="page" href="{{ url('/pages/compras-souvenirs.html') }}">Compras</a></li>
      </ul>
    </div>
  </div>
</nav>

@if ($catSec->is_visible)
<div class="container text-center my-5">
  <h2 class="display-6 fw-normal" style="font-family: 'Cormorant Garamond', serif; color: #0B2545;">
    {{ $catSec->title }}
  </h2>
</div>

<div class="container-fluid px-5">
  <div class="d-flex flex-wrap gap-5 justify-content-center">
    @foreach ($souvenirs as $item)
      @php
        $imgUrl = $resolveAsset($item->image_path, 'img/compras_souvenirs/imagen1.1.jpg');
        $modalImgUrl = ! empty($item->meta['modal_imagen'])
          ? $resolveAsset($item->meta['modal_imagen'], 'img/compras_souvenirs/imagen1.1.jpg')
          : $imgUrl;
      @endphp
      <div class="card border-0 rounded-4 overflow-hidden text-white shadow"
           style="width: 18rem; height: 26rem; cursor: pointer;"
           data-bs-toggle="modal" data-bs-target="#modalLugar"
           onclick="cargarDatos(this)"
           data-imagen="{{ $modalImgUrl }}"
           data-titulo="{{ $item->title }}"
           data-resumen="{{ $item->subtitle }}"
           data-descripcion="{{ $item->description ?: $item->subtitle }}"
           data-tipo="{{ $item->category ?? 'Artesanía' }}"
           data-ubicacion="{{ $item->meta['ubicacion'] ?? 'Bacalar' }}"
           data-recomendado="{{ $item->meta['recomendado'] ?? 'Artesanías, Historia y Cultura' }}"
           data-estado="{{ $item->meta['estado'] ?? '' }}">

        <img src="{{ $imgUrl }}" class="card-img object-fit-cover w-100 h-100" alt="{{ $item->title }}">

        <div class="card-img-overlay p-4 d-flex flex-column justify-content-end"
             style="background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.3) 50%, transparent 100%);">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title m-0 fs-3 text-uppercase" style="font-family: Georgia, serif; letter-spacing: 1px;">{{ $item->title }}</h5>
            <span class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.4); background-color: rgba(255,255,255,0.15);">↗</span>
          </div>
          <p class="card-text small text-white mb-0">{{ $item->subtitle }}</p>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endif

<div id="espacio-footer" style="width: 100%; height: 120px; display: block; clear: both;"></div>

<footer id="miFooter" class="text-white pt-5 pb-4" style="background-color: #0b223d; width: 100%; margin: 0;">
  <div class="container py-3">
    <div class="row gy-4 justify-content-between align-items-start pb-5">
      <div class="col-lg-5">
        <p class="text-uppercase fw-bold small mb-3" style="letter-spacing: 1.5px; font-size: 0.78rem;">BACALAR</p>
        <h2 class="display-6 fw-normal mb-4" style="font-family: Georgia, 'Times New Roman', serif; line-height: 1.2;">
          Déjate llevar por los<br>colores de la laguna.
        </h2>
        <a href="{{ route('home') }}" class="btn rounded-pill px-4 py-2 text-white text-uppercase fw-semibold d-inline-flex align-items-center gap-3" style="border: 1px solid rgba(255, 255, 255, 0.35); font-size: 0.72rem; letter-spacing: 1px;">
          DESCUBRIR BACALAR <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="col-lg-6">
        <div class="row gy-4">
          <div class="col-4">
            <h6 class="text-uppercase fw-semibold mb-3" style="color: #5ba4cf; font-size: 0.68rem; letter-spacing: 1.2px;">EXPLORA</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 0.75rem; letter-spacing: 0.8px;">
              <li><a href="{{ route('home') }}" class="text-white text-decoration-none text-uppercase">DESCUBRE</a></li>
              <li><a href="{{ url('/pages/actividades-recreativas.html') }}" class="text-white text-decoration-none text-uppercase">EXPERIENCIAS</a></li>
              <li><a href="{{ url('/pages/consejos-recomendaciones.html') }}" class="text-white text-decoration-none text-uppercase">PLANIFICA</a></li>
            </ul>
          </div>
          <div class="col-4">
            <h6 class="text-uppercase fw-semibold mb-3" style="color: #5ba4cf; font-size: 0.68rem; letter-spacing: 1.2px;">INSPÍRATE</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 0.75rem; letter-spacing: 0.8px;">
              <li><a href="{{ route('home') }}#cultura" class="text-white text-decoration-none text-uppercase">HISTORIA</a></li>
              <li><a href="{{ url('/pages/cultura-tradiciones.html') }}" class="text-white text-decoration-none text-uppercase">CULTURA</a></li>
              <li><a href="{{ route('home') }}#galeria" class="text-white text-decoration-none text-uppercase">GALERÍA</a></li>
            </ul>
          </div>
          <div class="col-4">
            <h6 class="text-uppercase fw-semibold mb-3" style="color: #5ba4cf; font-size: 0.68rem; letter-spacing: 1.2px;">CONECTA</h6>
            <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 0.75rem; letter-spacing: 0.8px;">
              <li><a href="#" class="text-white text-decoration-none text-uppercase">CONTACTO</a></li>
              <li><a href="#" class="text-white text-decoration-none text-uppercase d-inline-flex align-items-center gap-2"><i class="bi bi-instagram"></i> INSPIRACIÓN</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <hr style="border-color: rgba(255, 255, 255, 0.15); opacity: 1;">

    <div class="position-relative text-center pt-4 pb-2">
      <div class="user-select-none text-uppercase" style="font-family: Georgia, 'Times New Roman', serif; font-size: clamp(3.5rem, 9vw, 6.5rem); letter-spacing: 0.18em; color: rgba(255, 255, 255, 0.06); line-height: 1;">
        BACALAR
      </div>
      <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 0.65rem; letter-spacing: 1.2px; color: rgba(255, 255, 255, 0.55);">
        <span>DESTINO · NATURALEZA · CULTURA</span>
        <span>QUINTANA ROO · MÉXICO</span>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<div class="modal" id="modalLugar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
      <div class="row g-0">
        <div class="col-md-5 position-relative text-white modal-body-img">
          <img id="m-img" src="" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0" alt="" decoding="async">
          <div class="position-relative h-100 d-flex flex-column justify-content-between p-4 degradado-img">
            <div>
              <span class="d-inline-block rounded-pill px-4 py-1 shadow-sm" style="background-color: #2c629e;">
                <h3 id="m-titulo" class="m-0 fs-4 text-uppercase text-white titulo-modal"></h3>
              </span>
            </div>
            <div>
              <div class="d-flex justify-content-end align-items-center mb-2">
                <button type="button" data-bs-dismiss="modal" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center btn-cerrar-modal">↙</button>
              </div>
              <p id="m-resumen" class="small text-white-75 mb-0"></p>
            </div>
          </div>
        </div>

        <div class="col-md-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-between text-secondary">
          <p id="m-descripcion" class="mb-4 descripcion-modal"></p>
          <div>
            <div class="d-flex align-items-center py-3 fila-detalle">
              <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0 icono-circulo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg>
              </div>
              <div class="row w-100 align-items-center m-0">
                <div class="col-5 small text-muted ps-0">{{ $catSec->content['label_tipo'] ?? 'Tipo:' }}</div>
                <div id="m-tipo" class="col-7 fw-semibold text-dark small pe-0"></div>
              </div>
            </div>

            <div class="d-flex align-items-center py-3 fila-detalle">
              <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0 icono-circulo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </div>
              <div class="row w-100 align-items-center m-0">
                <div class="col-5 small text-muted ps-0">{{ $catSec->content['label_ubicacion'] ?? 'Ubicación:' }}</div>
                <div id="m-ubicacion" class="col-7 fw-semibold text-dark small pe-0"></div>
              </div>
            </div>

            <div class="d-flex align-items-center py-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0 icono-circulo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              </div>
              <div class="row w-100 align-items-center m-0">
                <div class="col-5 small text-muted ps-0">{{ $catSec->content['label_recomendado'] ?? 'Recomendado para:' }}</div>
                <div id="m-recomendado" class="col-7 fw-semibold text-dark small pe-0"></div>
              </div>
            </div>
          </div>

          <div class="mt-4 pt-1 ps-5 ms-2">
            <span class="fw-bold small estado-activo"><span id="m-estado"></span></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const elImg = document.getElementById('m-img');
  const elTitulo = document.getElementById('m-titulo');
  const elResumen = document.getElementById('m-resumen');
  const elDescripcion = document.getElementById('m-descripcion');
  const elTipo = document.getElementById('m-tipo');
  const elUbicacion = document.getElementById('m-ubicacion');
  const elRecomendado = document.getElementById('m-recomendado');
  const elEstado = document.getElementById('m-estado');

  function cargarDatos(card) {
    const datos = card.dataset;
    elImg.src = datos.imagen || '';
    elTitulo.textContent = datos.titulo || '';
    elResumen.textContent = datos.resumen || '';
    elDescripcion.textContent = datos.descripcion || '';
    elTipo.textContent = datos.tipo || '';
    elUbicacion.textContent = datos.ubicacion || '';
    elRecomendado.textContent = datos.recomendado || '';
    elEstado.textContent = datos.estado || '';
  }
</script>
  </body>
</html>
