@php
  $pageData = \App\Support\SubpageRegistry::loadPageData('comunidades', true);
  $sections = $pageData['sections'];
  $collections = $pageData['collections'];

  $heroSec = $sections->get('hero');
  $headSec = $sections->get('encabezado');
  $comunidadesItems = $collections['comunidades'] ?? collect();

  $resolveImg = function (?string $path, string $fallback = 'img/comunidades/bacalar.webp') {
    $clean = trim((string) ($path ?: $fallback));
    if ($clean === '') return asset($fallback);
    if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://', '/', 'data:'])) {
      return $clean;
    }
    return asset($clean);
  };

  $heroImgUrl = $resolveImg($heroSec->content['hero_image'] ?? '', 'img/comunidades/hero.webp');
  $heroAlt = $heroSec->content['hero_alt'] ?? 'Collage de presentación de Bacalar y sus comunidades';

  $labelTipo = $headSec->content['modal_label_tipo'] ?? 'Tipo:';
  $labelUbicacion = $headSec->content['modal_label_ubicacion'] ?? 'Ubicación:';
  $labelRecomendado = $headSec->content['modal_label_recomendado'] ?? 'Recomendado para:';

  $comunidadesPayload = $comunidadesItems->map(function ($item) use ($resolveImg) {
    $meta = $item->meta ?? [];
    $cardImg = $resolveImg($item->image_path ?? '', 'img/comunidades/bacalar.webp');
    $modalImg = ! empty($meta['modal_imagen'])
      ? $resolveImg($meta['modal_imagen'], 'img/comunidades/bacalar.webp')
      : $cardImg;

    return [
      'titulo' => $item->title,
      'modal_titulo' => ! empty($meta['modal_titulo']) ? $meta['modal_titulo'] : $item->title,
      'imagen' => $cardImg,
      'modal_imagen' => $modalImg,
      'alt' => ! empty($meta['alt']) ? $meta['alt'] : $item->title,
      'resumen' => $item->subtitle ?? '',
      'modal_resumen' => ! empty($meta['modal_resumen']) ? $meta['modal_resumen'] : ($item->subtitle ?? ''),
      'descripcion' => $item->description ?: ($item->subtitle ?? ''),
      'tipo' => $item->category ?: 'Comunidad',
      'ubicacion' => $meta['ubicacion'] ?? 'Municipio de Bacalar',
      'recomendado' => $meta['recomendado'] ?? 'Turismo comunitario',
      'extra_label' => $meta['extra_label'] ?? '',
      'extra_value' => $meta['extra_value'] ?? '',
    ];
  })->values()->all();
@endphp
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light dark">
<link rel="icon" href="data:,">
<title>{{ $heroSec->title }} — Bacalar</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --navy:#0d254c;
    --navy-bar:#1e3d6b;
    --navy-deep:#0b223d;
    --navy-title:#0B2545;
    --teal:#45c4b0;
    --sky:#5ba4cf;
    --bg:#ffffff;
    --bg-soft:#f4f7fa;
    --ink:#1c2b3a;
    --muted:#5b6b7c;
    --line:#e2e9f0;
    --card-text-dim:rgba(255,255,255,.62);
  }
  @media (prefers-color-scheme: dark){
    :root{
      --bg:#0d1622;
      --bg-soft:#122033;
      --ink:#e8eef5;
      --muted:#a7b7c7;
      --navy-title:#dbe9f7;
      --line:#223650;
    }
  }
  *{box-sizing:border-box}
  html{scroll-behavior:smooth}
  body{margin:0;font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--ink);line-height:1.55}
  img{display:block;max-width:100%}
  button{font:inherit;min-height:36px}

  /* ---------- HERO ---------- */
  .hero{position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#0b223d}
  .hero img{width:100%;height:auto;max-height:82vh;object-fit:cover;object-position:center}
  .hero::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(6,24,48,.08),rgba(6,24,48,.28))}
  .hero h1{position:absolute;z-index:2;margin:0;color:#fff;font-family:'Cormorant Garamond',Georgia,serif;font-weight:500;font-size:clamp(3.2rem,11vw,7.5rem);letter-spacing:.01em;text-shadow:0 3px 24px rgba(0,0,0,.45);text-align:center;padding:0 1rem}

  /* ---------- NAV ---------- */
  nav.mainnav{background:var(--navy-bar);padding:.65rem .75rem;position:sticky;top:0;z-index:40;box-shadow:0 2px 14px rgba(6,24,48,.25)}
  nav.mainnav ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:.15rem .35rem}
  nav.mainnav a{display:inline-flex;align-items:center;min-height:36px;padding:.45rem .55rem;color:#fff;text-decoration:none;text-transform:uppercase;font-weight:600;font-size:.72rem;letter-spacing:.4px;white-space:nowrap;border-bottom:2px solid transparent;transition:color .2s,border-color .2s}
  nav.mainnav a:hover{color:var(--teal)}
  nav.mainnav a.active{color:var(--teal);border-bottom-color:var(--teal)}

  /* ---------- HEADING ---------- */
  .page-head{text-align:center;padding:3rem 1.25rem .5rem;max-width:760px;margin:0 auto}
  .page-head h2{font-family:'Cormorant Garamond',Georgia,serif;font-weight:500;font-size:clamp(2.2rem,6vw,3.2rem);color:var(--navy-title);margin:0 0 .6rem}
  .page-head p{color:var(--muted);margin:0;font-size:1rem}

  /* ---------- CARDS ---------- */
  .grid{max-width:1280px;margin:0 auto;padding:2.2rem clamp(1rem,4vw,3rem) 4rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(258px,1fr));gap:2rem;justify-items:center}
  .card{width:100%;max-width:19rem;height:26rem;border:0;border-radius:1.3rem;overflow:hidden;background:var(--navy);color:#fff;cursor:pointer;text-align:left;padding:0;display:flex;flex-direction:column;box-shadow:0 14px 34px rgba(9,32,66,.26);transition:transform .25s ease,box-shadow .25s ease}
  .card:hover,.card:focus-visible{transform:translateY(-5px);box-shadow:0 22px 44px rgba(9,32,66,.38);outline:none}
  .card:focus-visible{box-shadow:0 0 0 3px var(--teal),0 22px 44px rgba(9,32,66,.38)}
  .card .photo{height:50%;flex:0 0 50%;overflow:hidden;width:100%}
  .card .photo img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
  .card:hover .photo img{transform:scale(1.05)}
  .card .body{flex:1;padding:1.4rem 1.5rem;display:flex;flex-direction:column;justify-content:center;width:100%}
  .card .row{display:flex;justify-content:space-between;align-items:center;gap:.75rem;margin-bottom:.55rem}
  .card h3{margin:0;font-family:Georgia,'Times New Roman',serif;font-weight:500;font-size:1.55rem;text-transform:uppercase;letter-spacing:1px;line-height:1.15}
  .card .arrow{flex:0 0 auto;width:40px;height:40px;border:1px solid rgba(255,255,255,.4);background:rgba(255,255,255,.08);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.05rem;color:#fff}
  .card p{margin:0;font-size:.86rem;color:var(--card-text-dim);line-height:1.55}

  /* ---------- MODAL ---------- */
  .modal-backdrop{position:fixed;inset:0;z-index:100;background:rgba(6,18,36,.72);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center;padding:1rem}
  .modal-backdrop.open{display:flex}
  .modal{background:#fff;color:#33475e;border-radius:1.3rem;overflow:hidden;max-width:880px;width:100%;max-height:92vh;overflow-y:auto;box-shadow:0 30px 80px rgba(0,0,0,.45);display:grid;grid-template-columns:5fr 7fr}
  @media (prefers-color-scheme: dark){ .modal{background:#132238;color:#c3d2e2} }
  .modal .m-photo{position:relative;min-height:340px;background:#0b223d}
  .modal .m-photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  .modal .m-photo .shade{position:absolute;inset:0;background:linear-gradient(0deg,rgba(6,22,44,.88) 0%,rgba(6,22,44,.25) 55%,rgba(6,22,44,0) 100%);display:flex;flex-direction:column;justify-content:flex-end;padding:1.4rem;color:#fff}
  .modal .m-photo .shade .row{display:flex;justify-content:space-between;align-items:center;gap:.75rem;margin-bottom:.4rem}
  .modal .m-photo h3{margin:0;font-family:Georgia,serif;font-weight:500;font-size:1.7rem;text-transform:uppercase;letter-spacing:1px;line-height:1.15}
  .modal .m-photo p{margin:0;font-size:.86rem;color:rgba(255,255,255,.82)}
  .btn-close{flex:0 0 auto;width:42px;height:42px;border-radius:50%;border:1px solid rgba(255,255,255,.55);background:rgba(255,255,255,.1);color:#fff;font-size:1.1rem;cursor:pointer;display:flex;align-items:center;justify-content:center}
  .modal .m-info{padding:2rem 2.1rem;display:flex;flex-direction:column}
  .modal .m-info .desc{margin:0 0 1.4rem;font-size:.96rem;line-height:1.7}
  .detail{display:flex;align-items:center;gap:1rem;padding:.85rem 0;border-top:1px solid var(--line)}
  .detail:first-of-type{border-top:0}
  .detail.is-hidden{display:none}
  .detail .ic{flex:0 0 auto;width:44px;height:44px;border-radius:50%;background:var(--bg-soft);border:1px solid var(--line);display:flex;align-items:center;justify-content:center;color:var(--navy-bar)}
  @media (prefers-color-scheme: dark){ .detail .ic{color:var(--sky)} }
  .detail .lab{flex:0 0 38%;font-size:.85rem;color:var(--muted)}
  .detail .val{font-size:.88rem;font-weight:600;color:var(--ink)}
  @media (max-width:680px){
    .modal{grid-template-columns:1fr}
    .modal .m-photo{min-height:300px}
    .modal .m-info{padding:1.5rem 1.3rem}
  }

  /* ---------- FOOTER ---------- */
  footer{background:var(--navy-deep);color:#fff;padding:3.2rem 0 1.6rem;margin-top:2rem}
  footer .wrap{max-width:1200px;margin:0 auto;padding:0 clamp(1rem,4vw,2.5rem)}
  footer .top{display:flex;flex-wrap:wrap;gap:2.5rem;justify-content:space-between;padding-bottom:2.6rem}
  footer .brand{max-width:430px}
  footer .brand .k{text-transform:uppercase;font-weight:700;font-size:.78rem;letter-spacing:1.5px;margin:0 0 .8rem}
  footer .brand h2{font-family:Georgia,'Times New Roman',serif;font-weight:400;font-size:clamp(1.7rem,4vw,2.3rem);line-height:1.2;margin:0 0 1.4rem}
  footer .cta{display:inline-flex;align-items:center;gap:.7rem;min-height:40px;border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:.55rem 1.3rem;color:#fff;text-decoration:none;text-transform:uppercase;font-weight:600;font-size:.72rem;letter-spacing:1px}
  footer .cols{display:flex;gap:clamp(2rem,6vw,4.5rem);flex-wrap:wrap}
  footer .cols h6{text-transform:uppercase;font-weight:600;color:var(--sky);font-size:.68rem;letter-spacing:1.2px;margin:0 0 .9rem}
  footer .cols ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:.35rem}
  footer .cols a{color:#fff;text-decoration:none;text-transform:uppercase;font-size:.75rem;letter-spacing:.8px;display:inline-flex;align-items:center;min-height:32px}
  footer .cols a:hover{color:var(--teal)}
  footer hr{border:0;border-top:1px solid rgba(255,255,255,.15);margin:0}
  footer .giant{text-align:center;font-family:Georgia,serif;text-transform:uppercase;font-size:clamp(3.2rem,9vw,6.5rem);letter-spacing:.18em;color:rgba(255,255,255,.06);line-height:1;padding:1.4rem 0 .4rem;user-select:none}
  footer .meta{display:flex;justify-content:space-between;flex-wrap:wrap;gap:.5rem;font-size:.65rem;letter-spacing:1.2px;color:rgba(255,255,255,.55);text-transform:uppercase}
</style>
</head>
<body>

<!-- HERO -->
@if ($heroSec->is_visible)
<header class="hero">
  <img src="{{ $heroImgUrl }}" alt="{{ $heroAlt }}">
  <h1>{{ $heroSec->title }}</h1>
</header>
@endif

<!-- BARRA DE NAVEGACIÓN -->
<nav class="mainnav" aria-label="Navegación principal">
  <ul>
    <li><a href="{{ route('home') }}#galeria">Galería</a></li>
    <li><a href="{{ route('home') }}#naturaleza">Naturaleza</a></li>
    <li><a href="{{ route('home') }}#cultura">Historia</a></li>
    <li><a href="{{ route('home') }}#monumentos">Monumentos</a></li>
    <li><a class="active" aria-current="page" href="{{ url('/pages/comunidades.html') }}">Comunidades</a></li>
    <li><a href="{{ url('/pages/cultura-tradiciones.html') }}">Cultura y tradiciones</a></li>
    <li><a href="{{ route('home') }}#naturaleza">Atractivos</a></li>
    <li><a href="{{ url('/pages/consejos-recomendaciones.html') }}">Consejos</a></li>
    <li><a href="{{ url('/pages/gastronomia.html') }}">Gastronomía</a></li>
    <li><a href="{{ url('/pages/actividades-recreativas.html') }}">Actividades recreativas</a></li>
    <li><a href="{{ url('/pages/compras-souvenirs.html') }}">Compras</a></li>
  </ul>
</nav>

<!-- TÍTULO Y TARJETAS -->
@if ($headSec->is_visible)
<div class="page-head" id="comunidades">
  <h2>{{ $headSec->title }}</h2>
  <p>{{ $headSec->subtitle }}</p>
</div>

<main class="grid" id="grid">
  @foreach ($comunidadesPayload as $idx => $c)
    <button type="button" class="card" aria-haspopup="dialog" data-community-index="{{ $idx }}">
      <span class="photo">
        <img src="{{ $c['imagen'] }}" alt="{{ $c['alt'] }}" loading="{{ $idx < 4 ? 'eager' : 'lazy' }}">
      </span>
      <span class="body">
        <span class="row">
          <h3>{{ $c['titulo'] }}</h3>
          <span class="arrow" aria-hidden="true">↗</span>
        </span>
        <p>{{ $c['resumen'] }}</p>
      </span>
    </button>
  @endforeach
</main>
@endif

<!-- MODAL -->
<div class="modal-backdrop" id="backdrop" role="dialog" aria-modal="true" aria-labelledby="m-titulo">
  <div class="modal">
    <div class="m-photo">
      <img id="m-img" src="{{ $comunidadesPayload[0]['modal_imagen'] ?? asset('img/comunidades/bacalar.webp') }}" alt="Vista de una comunidad de Bacalar">
      <div class="shade">
        <div class="row">
          <h3 id="m-titulo"></h3>
          <button type="button" class="btn-close" id="btnClose" aria-label="Cerrar">✕</button>
        </div>
        <p id="m-resumen"></p>
      </div>
    </div>
    <div class="m-info">
      <p class="desc" id="m-descripcion"></p>
      <div class="detail">
        <span class="ic" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg></span>
        <span class="lab">{{ $labelTipo }}</span><span class="val" id="m-tipo"></span>
      </div>
      <div class="detail">
        <span class="ic" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
        <span class="lab">{{ $labelUbicacion }}</span><span class="val" id="m-ubicacion"></span>
      </div>
      <div class="detail">
        <span class="ic" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span>
        <span class="lab">{{ $labelRecomendado }}</span><span class="val" id="m-recomendado"></span>
      </div>
      <div class="detail is-hidden" id="m-extra-row">
        <span class="ic" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></span>
        <span class="lab" id="m-extra-label"></span><span class="val" id="m-extra-value"></span>
      </div>
    </div>
  </div>
</div>

<!-- PIE DE PÁGINA -->
<footer>
  <div class="wrap">
    <div class="top">
      <div class="brand">
        <p class="k">Bacalar</p>
        <h2>Déjate llevar por los<br>colores de la laguna.</h2>
        <a class="cta" href="{{ route('home') }}">Descubrir Bacalar <span aria-hidden="true">→</span></a>
      </div>
      <div class="cols">
        <div>
          <h6>Explora</h6>
          <ul>
            <li><a href="{{ route('home') }}">Descubre</a></li>
            <li><a href="{{ url('/pages/actividades-recreativas.html') }}">Experiencias</a></li>
            <li><a href="{{ url('/pages/consejos-recomendaciones.html') }}">Planifica</a></li>
          </ul>
        </div>
        <div>
          <h6>Inspírate</h6>
          <ul>
            <li><a href="{{ route('home') }}#cultura">Historia</a></li>
            <li><a href="{{ url('/pages/cultura-tradiciones.html') }}">Cultura</a></li>
            <li><a href="{{ route('home') }}#galeria">Galería</a></li>
          </ul>
        </div>
        <div>
          <h6>Conecta</h6>
          <ul>
            <li><a href="{{ url('/pages/consejos-recomendaciones.html') }}">Contacto</a></li>
            <li><a href="{{ route('home') }}#galeria">Inspiración</a></li>
          </ul>
        </div>
      </div>
    </div>
    <hr>
    <div class="giant" aria-hidden="true">Bacalar</div>
    <div class="meta">
      <span>Destino · Naturaleza · Cultura</span>
      <span>Quintana Roo · México</span>
    </div>
  </div>
</footer>

<script>
  var COMUNIDADES = @json($comunidadesPayload);
  var backdrop = document.getElementById('backdrop');
  var elImg = document.getElementById('m-img');
  var extraRow = document.getElementById('m-extra-row');
  var lastFocus = null;

  document.querySelectorAll('[data-community-index]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var idx = parseInt(btn.getAttribute('data-community-index'), 10);
      if (!isNaN(idx) && COMUNIDADES[idx]) {
        cargarDatos(COMUNIDADES[idx]);
      }
    });
  });

  function cargarDatos(c){
    lastFocus = document.activeElement;
    elImg.src = c.modal_imagen || c.imagen;
    elImg.alt = c.alt || c.titulo;
    document.getElementById('m-titulo').textContent = c.modal_titulo || c.titulo;
    document.getElementById('m-resumen').textContent = c.modal_resumen || c.resumen;
    document.getElementById('m-descripcion').textContent = c.descripcion || c.resumen;
    document.getElementById('m-tipo').textContent = c.tipo;
    document.getElementById('m-ubicacion').textContent = c.ubicacion;
    document.getElementById('m-recomendado').textContent = c.recomendado;

    if (c.extra_label && c.extra_value) {
      document.getElementById('m-extra-label').textContent = c.extra_label;
      document.getElementById('m-extra-value').textContent = c.extra_value;
      extraRow.classList.remove('is-hidden');
    } else {
      extraRow.classList.add('is-hidden');
    }

    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
    document.getElementById('btnClose').focus();
  }

  function cerrar(){
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
    if (lastFocus) lastFocus.focus();
  }

  document.getElementById('btnClose').addEventListener('click', cerrar);
  backdrop.addEventListener('click', function(e){ if (e.target === backdrop) cerrar(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && backdrop.classList.contains('open')) cerrar(); });
</script>
</body>
</html>
