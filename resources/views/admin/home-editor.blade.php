<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Editor de Página Principal — Bacalar Tourism</title>

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Estilos del Admin Panel -->
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

  <!-- ========================================================================
       BARRA DE NAVEGACIÓN SUPERIOR
       ======================================================================== -->
  <nav class="admin-navbar sticky-top">
    <div class="container-fluid px-lg-4 d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <button class="admin-hamburger-btn d-xxl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Abrir menú de navegación">
          <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('admin.index') }}" class="admin-brand">
          <i class="bi bi-compass"></i>
          <span>Admin</span>
        </a>
      </div>

      <div class="admin-nav-links d-none d-xxl-flex">
        <a href="{{ route('admin.index') }}" class="admin-nav-item">
          <i class="bi bi-grid-fill"></i>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.home.edit') }}" class="admin-nav-item active">
          <i class="bi bi-layout-text-window-reverse"></i>
          <span>Página Principal</span>
        </a>
        <a href="{{ route('admin.index') }}#consejos" class="admin-nav-item">
          <i class="bi bi-envelope"></i>
          <span>Consejos</span>
        </a>
        <a href="{{ route('admin.index') }}#artesanias" class="admin-nav-item">
          <i class="bi bi-brush"></i>
          <span>Artesanías</span>
        </a>
        <a href="{{ route('admin.index') }}#galeria" class="admin-nav-item">
          <i class="bi bi-images"></i>
          <span>Galería</span>
        </a>
        <a href="{{ route('admin.index') }}#tours" class="admin-nav-item">
          <i class="bi bi-flag"></i>
          <span>Tours</span>
        </a>
        <a href="{{ route('admin.index') }}#hoteles" class="admin-nav-item">
          <i class="bi bi-building"></i>
          <span>Hoteles</span>
        </a>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.logout') }}" class="admin-logout-btn d-none d-sm-inline-flex">
          <i class="bi bi-box-arrow-right"></i>
          <span>Salir</span>
        </a>
        <a href="{{ route('admin.logout') }}" class="admin-logout-btn d-sm-none px-2" title="Salir">
          <i class="bi bi-box-arrow-right"></i>
        </a>
      </div>
    </div>
  </nav>

  <!-- ========================================================================
       SIDEBAR ANIMADO OFFCANVAS
       ======================================================================== -->
  <aside class="offcanvas offcanvas-start admin-sidebar-offcanvas" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="admin-sidebar-header">
      <a href="{{ route('admin.index') }}" class="admin-sidebar-brand" id="adminSidebarLabel">
        <i class="bi bi-compass"></i>
        <span>Admin Bacalar</span>
      </a>
      <button type="button" class="sidebar-close-btn" data-bs-dismiss="offcanvas" aria-label="Cerrar menú">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <div class="admin-sidebar-body">
      <div class="sidebar-user-card">
        <div class="sidebar-avatar">AD</div>
        <div>
          <div class="fw-bold text-white small">Administrador</div>
          <div class="d-flex align-items-center gap-1 small text-success" style="font-size: 0.75rem;">
            <span class="admin-status-dot"></span>
            <span>Sistema en línea</span>
          </div>
        </div>
      </div>

      <div class="sidebar-heading">Principal</div>
      <div class="sidebar-nav-list mb-3">
        <a href="{{ route('admin.index') }}" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-sky">
            <i class="bi bi-grid-fill"></i>
          </div>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.home.edit') }}" class="sidebar-nav-item active">
          <div class="sidebar-icon-box icon-dark-slate">
            <i class="bi bi-layout-text-window-reverse"></i>
          </div>
          <span>Página Principal</span>
        </a>
      </div>

      <div class="sidebar-heading">Módulos de Gestión</div>
      <div class="sidebar-nav-list">
        <a href="{{ route('admin.index') }}#tours" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-teal"><i class="bi bi-flag-fill"></i></div>
          <span>Tours</span>
        </a>
        <a href="{{ route('admin.index') }}#consejos" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-sky"><i class="bi bi-envelope-fill"></i></div>
          <span>Consejos y recomendaciones</span>
        </a>
        <a href="{{ route('admin.index') }}#hoteles" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-purple"><i class="bi bi-door-open-fill"></i></div>
          <span>Hoteles</span>
        </a>
        <a href="{{ route('admin.index') }}#artesanias" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-amber"><i class="bi bi-palette-fill"></i></div>
          <span>Artesanías</span>
        </a>
        <a href="{{ route('admin.index') }}#galeria" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-cyan"><i class="bi bi-images"></i></div>
          <span>Galería de Imágenes</span>
        </a>
      </div>
    </div>

    <div class="admin-sidebar-footer">
      <a href="{{ route('admin.logout') }}" class="btn-sidebar-logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Cerrar sesión</span>
      </a>
    </div>
  </aside>

  <!-- ========================================================================
       CONTENIDO PRINCIPAL DEL EDITOR MODULAR (MATERIAL UI)
       ======================================================================== -->
  <main class="admin-main container-fluid px-3 px-sm-4 px-xl-5 py-3 py-md-4">

    <!-- 1. CABECERA DEL EDITOR -->
    <header class="admin-header-card mb-3 mb-md-4">
      <div>
        <nav class="mui-breadcrumb" aria-label="Ruta de navegación">
          <a href="{{ route('admin.index') }}">Dashboard</a>
          <i class="bi bi-chevron-right" style="font-size: 0.68rem;"></i>
          <span>Página Principal</span>
        </nav>
        <h1 class="admin-header-title">
          <span>Administrar Página Principal</span>
          <span class="admin-status-badge">
            <span class="admin-status-dot"></span>
            {{ ($dbConnected ?? false) ? 'PostgreSQL conectado' : 'Maqueta modular (BD pendiente)' }}
          </span>
        </h1>
        <p class="admin-header-sub">Gestiona textos, imágenes, enlaces y visibilidad de las secciones del Index.</p>
      </div>

      <div class="mui-header-actions">
        <a href="{{ route('home') }}" target="_blank" class="btn-mui-outlined">
          <i class="bi bi-eye"></i>
          <span>Ver sitio público</span>
        </a>
        <button type="button" class="btn-mui-contained" id="btnSaveMockup">
          <i class="bi bi-check2-circle"></i>
          <span>Guardar cambios</span>
        </button>
      </div>
    </header>

    <!-- 2. LAYOUT MODULAR: RAIL DE SECCIONES + SUPERFICIE MATERIAL UI -->
    <div class="mui-editor-layout">

      <!-- Rail lateral de módulos (se convierte en barra horizontal en móvil/tablet) -->
      <aside class="mui-section-rail" aria-label="Secciones de la página principal">
        <h2 class="mui-rail-title">Secciones del Index (10)</h2>
        <div class="mui-rail-list" role="tablist">
          <button type="button" class="mui-rail-btn active" data-module="hero" role="tab" aria-selected="true">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-sky"><i class="bi bi-image-fill"></i></span>
              <span>1. Hero / Portada</span>
            </span>
            <span class="mui-rail-dot" data-dot="hero" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="nav" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-indigo"><i class="bi bi-menu-button-wide-fill"></i></span>
              <span>2. Navegación</span>
            </span>
            <span class="mui-rail-dot" data-dot="nav" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="galeria" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-cyan"><i class="bi bi-images"></i></span>
              <span>3. Galería Visual</span>
            </span>
            <span class="mui-rail-dot" data-dot="galeria" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="naturaleza" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-teal"><i class="bi bi-water"></i></span>
              <span>4. Laguna y Cenotes</span>
            </span>
            <span class="mui-rail-dot" data-dot="naturaleza" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="cultura" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-orange"><i class="bi bi-bank2"></i></span>
              <span>5. Cultura e Historia</span>
            </span>
            <span class="mui-rail-dot" data-dot="cultura" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="experiencias" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-amber"><i class="bi bi-compass-fill"></i></span>
              <span>6. Vive Bacalar</span>
            </span>
            <span class="mui-rail-dot" data-dot="experiencias" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="compras" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-rose"><i class="bi bi-bag-heart-fill"></i></span>
              <span>7. Banner Compras</span>
            </span>
            <span class="mui-rail-dot" data-dot="compras" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="monumentos" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-purple"><i class="bi bi-geo-alt-fill"></i></span>
              <span>8. Monumentos</span>
            </span>
            <span class="mui-rail-dot" data-dot="monumentos" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="guia" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-emerald"><i class="bi bi-map-fill"></i></span>
              <span>9. Guía y Mapa</span>
            </span>
            <span class="mui-rail-dot" data-dot="guia" title="Visible"></span>
          </button>

          <button type="button" class="mui-rail-btn" data-module="footer" role="tab" aria-selected="false">
            <span class="mui-rail-btn-left">
              <span class="mui-rail-icon color-slate"><i class="bi bi-layout-three-columns"></i></span>
              <span>10. Footer y Redes</span>
            </span>
            <span class="mui-rail-dot" data-dot="footer" title="Visible"></span>
          </button>
        </div>
      </aside>

      <!-- Superficie de edición modular -->
      <section class="mui-editor-surface" aria-label="Propiedades de sección">

        <!-- ================================================================
             MÓDULO 1: HERO / PORTADA
             ================================================================ -->
        @php $heroSec = $sections->get('hero'); @endphp
        <div class="mui-module-panel active" id="module-hero" data-section-slug="hero" data-section-name="Hero / Portada">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-sky"><i class="bi bi-image-fill"></i></span>
                  <span>Sección 1: Hero / Portada Principal</span>
                </h2>
                <p class="mui-card-desc">Configura la portada inicial, medios de fondo, logotipos y botón de acción.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="hero" {{ ($heroSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-h1">Título oculto SEO (H1)</label>
                  <input type="text" id="hero-h1" class="mui-input" data-field="title" value="{{ $heroSec?->title ?? 'Bacalar — Pueblo Mágico | Laguna de los Siete Colores' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-cta-text">Texto del botón CTA</label>
                  <input type="text" id="hero-cta-text" class="mui-input" data-content="cta_text" value="{{ $heroSec?->content['cta_text'] ?? 'Descubrir Bacalar' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-cta-link">Destino del botón CTA</label>
                  <input type="text" id="hero-cta-link" class="mui-input" data-content="cta_href" value="{{ $heroSec?->content['cta_href'] ?? '#sec-nav' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-video">Ruta de video de fondo (opcional)</label>
                  <input type="text" id="hero-video" class="mui-input" data-content="bg_video" value="{{ $heroSec?->content['bg_video'] ?? 'videos/hero/hero-bg.mp4' }}" placeholder="videos/hero/hero-bg.mp4">
                </div>
              </div>
            </div>
          </div>

          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h3 class="mui-card-title">Recursos Visuales de Portada</h3>
                <p class="mui-card-desc">Imagen aérea de fondo y logotipos institucionales.</p>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-media-card">
                  <img src="{{ asset('img/hero/hero-bg.jpg') }}" alt="Fondo Hero" class="mui-media-thumb">
                  <div class="mui-media-info">
                    <div class="mui-media-name">hero-bg.jpg</div>
                    <div class="mui-media-meta">Fondo principal del Hero</div>
                  </div>
                  <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Selector de imagen abierto (maqueta)">
                    <i class="bi bi-upload"></i> Cambiar
                  </button>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="mui-media-card">
                  <img src="{{ asset('img/branding/logo-bacalar-hero.png') }}" alt="Logo Bacalar" class="mui-media-thumb mui-media-thumb--contain">
                  <div class="mui-media-info">
                    <div class="mui-media-name">logo-bacalar-hero.png</div>
                    <div class="mui-media-meta">Isotipo central (721 × 418 px)</div>
                  </div>
                  <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Selector de logotipo abierto (maqueta)">
                    <i class="bi bi-upload"></i> Cambiar
                  </button>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="mui-media-card">
                  <img src="{{ asset('img/branding/logo-upb.png') }}" alt="Logo UPB" class="mui-media-thumb mui-media-thumb--contain">
                  <div class="mui-media-info">
                    <div class="mui-media-name">logo-upb.png</div>
                    <div class="mui-media-meta">Logo institucional superior</div>
                  </div>
                  <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Selector de logo UPB abierto (maqueta)">
                    <i class="bi bi-upload"></i> Cambiar
                  </button>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="mui-media-card">
                  <img src="{{ asset('img/branding/logo-pueblo-magico.png') }}" alt="Logo Pueblo Mágico" class="mui-media-thumb mui-media-thumb--contain">
                  <div class="mui-media-info">
                    <div class="mui-media-name">logo-pueblo-magico.png</div>
                    <div class="mui-media-meta">Distintivo Pueblo Mágico</div>
                  </div>
                  <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Selector de distintivo abierto (maqueta)">
                    <i class="bi bi-upload"></i> Cambiar
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 2: NAVEGACIÓN SECUNDARIA
             ================================================================ -->
        @php $navSec = $sections->get('nav'); @endphp
        <div class="mui-module-panel" id="module-nav" data-section-slug="nav" data-section-name="Navegación Secundaria">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-indigo"><i class="bi bi-menu-button-wide-fill"></i></span>
                  <span>Sección 2: Navegación Secundaria</span>
                </h2>
                <p class="mui-card-desc">Administra los enlaces de la barra sticky y su orden de aparición.</p>
              </div>
              <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn-mui-tonal" id="btnAddNavLink">
                  <i class="bi bi-plus-lg"></i> Añadir enlace
                </button>
                <label class="mui-switch-wrap form-check form-switch">
                  <input class="form-check-input js-module-toggle" type="checkbox" data-target="nav" {{ ($navSec?->is_visible ?? true) ? 'checked' : '' }}>
                  <span>Visible</span>
                </label>
              </div>
            </div>

            <div class="mui-item-list" id="navLinksList">
              @php
                $navRows = (isset($navLinks) && $navLinks->isNotEmpty()) ? $navLinks : collect([
                  (object) ['id' => null, 'label' => 'Galería', 'href' => '#galeria', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Naturaleza', 'href' => '#naturaleza', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Cultura', 'href' => '#cultura', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Experiencias', 'href' => '#experiencias', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Comunidades', 'href' => '/pages/comunidades', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Compras y Souvenirs', 'href' => '#compras', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Monumentos', 'href' => '#monumentos', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Guía de viaje', 'href' => '#guia', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Consejos', 'href' => '#', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Gastronomía', 'href' => '#', 'is_active' => true],
                  (object) ['id' => null, 'label' => 'Actividades recreativas', 'href' => '#', 'is_active' => true],
                ]);
              @endphp
              @foreach ($navRows as $item)
                <div class="mui-list-row js-nav-row" data-link-id="{{ $item->id }}">
                  <div class="mui-row-main">
                    <i class="bi bi-grip-vertical mui-drag-handle"></i>
                    <div class="row g-2 flex-grow-1">
                      <div class="col-12 col-sm-6">
                        <input type="text" class="mui-input py-1 js-nav-label" value="{{ $item->label }}" aria-label="Etiqueta">
                      </div>
                      <div class="col-12 col-sm-6">
                        <input type="text" class="mui-input py-1 js-nav-href" value="{{ $item->href }}" aria-label="Destino">
                      </div>
                    </div>
                  </div>
                  <div class="mui-row-actions">
                    <label class="mui-switch-wrap form-check form-switch me-1" title="Activar enlace">
                      <input class="form-check-input js-nav-active" type="checkbox" {{ ($item->is_active ?? true) ? 'checked' : '' }}>
                    </label>
                    <button type="button" class="btn-mui-icon js-nav-save" title="Guardar enlace">
                      <i class="bi bi-check2"></i>
                    </button>
                    <button type="button" class="btn-mui-icon js-nav-delete" title="Eliminar">
                      <i class="bi bi-trash3"></i>
                    </button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 3: GALERÍA VISUAL
             ================================================================ -->
        @php $galeriaSec = $sections->get('galeria'); @endphp
        <div class="mui-module-panel" id="module-galeria" data-section-slug="galeria" data-section-name="Galería Visual">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-cyan"><i class="bi bi-images"></i></span>
                  <span>Sección 3: Galería Visual</span>
                </h2>
                <p class="mui-card-desc">Encabezado y mosaicos fotográficos de Bacalar.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="galeria" {{ ($galeriaSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow / Antetítulo</label>
                  <input type="text" class="mui-input" data-field="eyebrow" value="{{ $galeriaSec?->eyebrow ?? 'Galería' }}">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título principal</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $galeriaSec?->title ?? 'Bacalar en imágenes' }}">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Subtítulo descriptivo</label>
                  <textarea class="mui-textarea" rows="2" data-field="subtitle">{{ $galeriaSec?->subtitle ?? 'Postales de la laguna, su arquitectura y la vida cotidiana del Pueblo Mágico.' }}</textarea>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="mui-label mb-0">Mosaicos de galería</span>
              <button type="button" class="btn-mui-tonal js-crud-open" data-entity="gallery" data-mode="create">
                <i class="bi bi-plus-lg"></i> Agregar imagen
              </button>
            </div>

            <div class="row g-2" id="galleryItemsList">
              @php
                $galleryRows = (isset($galleryItems) && $galleryItems->isNotEmpty()) ? $galleryItems : collect([
                  (object) ['id' => null, 'title' => 'Mosaico #1', 'image_path' => 'img/gallery/gallery-laguna-aerea.webp', 'caption' => 'Orden 1 · Alta resolución'],
                  (object) ['id' => null, 'title' => 'Mosaico #2', 'image_path' => 'img/gallery/gallery-fuerte.webp', 'caption' => 'Orden 2 · Alta resolución'],
                  (object) ['id' => null, 'title' => 'Mosaico #3', 'image_path' => 'img/gallery/gallery-card-cenote.webp', 'caption' => 'Orden 3 · Alta resolución'],
                  (object) ['id' => null, 'title' => 'Mosaico #4', 'image_path' => 'img/gallery/gallery-card-pueblo.webp', 'caption' => 'Orden 4 · Alta resolución'],
                ]);
              @endphp
              @foreach ($galleryRows as $item)
                <div class="col-12 col-sm-6">
                  <div class="mui-media-card">
                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="mui-media-thumb">
                    <div class="mui-media-info">
                      <div class="mui-media-name">{{ $item->title }}</div>
                      <div class="mui-media-meta">{{ $item->caption ?: $item->image_path }}</div>
                    </div>
                    <button type="button" class="btn-mui-icon js-crud-open"
                      data-entity="gallery"
                      data-mode="edit"
                      data-id="{{ $item->id }}"
                      data-title="{{ $item->title }}"
                      data-image="{{ $item->image_path }}"
                      data-caption="{{ $item->caption ?? '' }}"
                      title="Editar imagen">
                      <i class="bi bi-pencil"></i>
                    </button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 4: NATURALEZA Y CENOTES
             ================================================================ -->
        @php $naturalezaSec = $sections->get('naturaleza'); @endphp
        <div class="mui-module-panel" id="module-naturaleza" data-section-slug="naturaleza" data-section-name="Laguna y Cenotes">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-teal"><i class="bi bi-water"></i></span>
                  <span>Sección 4: Naturaleza y Cenotes</span>
                </h2>
                <p class="mui-card-desc">Bloque narrativo de la laguna y tarjetas de cenotes.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="naturaleza" {{ ($naturalezaSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" data-field="eyebrow" value="{{ $naturalezaSec?->eyebrow ?? 'Naturaleza' }}">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título de la sección</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $naturalezaSec?->title ?? 'La Laguna de los Siete Colores' }}">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Descripción principal</label>
                  <textarea class="mui-textarea" rows="3" data-field="subtitle">{{ $naturalezaSec?->subtitle ?? 'Sus diferentes profundidades, arenas blancas y corrientes subterráneas crean una paleta única de azules y turquesas.' }}</textarea>
                </div>
              </div>
            </div>
          </div>

          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h3 class="mui-card-title">Tarjetas de Cenotes</h3>
                <p class="mui-card-desc">Elementos destacados en la cuadrícula de cenotes.</p>
              </div>
              <button type="button" class="btn-mui-tonal js-crud-open" data-entity="cenote" data-mode="create">
                <i class="bi bi-plus-lg"></i> Nuevo cenote
              </button>
            </div>

            <div class="mui-item-list">
              @php
                $cenoteRows = (isset($cenotes) && $cenotes->isNotEmpty()) ? $cenotes : collect([
                  (object) ['id' => null, 'name' => 'Cenote Azul', 'description' => '', 'image_path' => 'img/nature/cenote-azul.webp'],
                  (object) ['id' => null, 'name' => 'Cenote Cocalitos', 'description' => '', 'image_path' => 'img/nature/cenote-cocalitos.webp'],
                  (object) ['id' => null, 'name' => 'Cenote Esmeralda', 'description' => '', 'image_path' => 'img/nature/cenote-esmeralda.webp'],
                ]);
              @endphp
              @foreach ($cenoteRows as $cenote)
                <div class="mui-list-row">
                  <div class="mui-row-main">
                    <span class="mui-rail-icon color-teal"><i class="bi bi-droplet-fill"></i></span>
                    <div>
                      <div class="fw-semibold small text-dark">{{ $cenote->name }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">{{ $cenote->description ?: 'Tarjeta activa en sección Naturaleza' }}</div>
                    </div>
                  </div>
                  <div class="mui-row-actions">
                    <button type="button" class="btn-mui-tonal js-crud-open"
                      data-entity="cenote"
                      data-mode="edit"
                      data-id="{{ $cenote->id }}"
                      data-title="{{ $cenote->name }}"
                      data-description="{{ $cenote->description ?? '' }}"
                      data-image="{{ $cenote->image_path ?? '' }}">Editar</button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 5: CULTURA E HISTORIA
             ================================================================ -->
        @php $culturaSec = $sections->get('cultura'); @endphp
        <div class="mui-module-panel" id="module-cultura" data-section-slug="cultura" data-section-name="Cultura e Historia">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-orange"><i class="bi bi-bank2"></i></span>
                  <span>Sección 5: Cultura e Historia</span>
                </h2>
                <p class="mui-card-desc">Narrativa histórica, identidad y tradiciones locales.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="cultura" {{ ($culturaSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" data-field="eyebrow" value="{{ $culturaSec?->eyebrow ?? 'Cultura e historia' }}">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título principal</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $culturaSec?->title ?? 'Memoria viva de Bacalar' }}">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Texto narrativo</label>
                  <textarea class="mui-textarea" rows="3" data-field="subtitle">{{ $culturaSec?->subtitle ?? 'Desde antiguos asentamientos mayas hasta historias de piratas y tradiciones que perduran en su gente.' }}</textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 6: EXPERIENCIAS Y COMUNIDADES
             ================================================================ -->
        @php $expSec = $sections->get('experiencias'); @endphp
        <div class="mui-module-panel" id="module-experiencias" data-section-slug="experiencias" data-section-name="Vive Bacalar">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-amber"><i class="bi bi-compass-fill"></i></span>
                  <span>Sección 6: Vive Bacalar y Comunidades</span>
                </h2>
                <p class="mui-card-desc">Experiencias comunitarias, turismo rural y artesanías.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="experiencias" {{ ($expSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" data-field="eyebrow" value="{{ $expSec?->eyebrow ?? 'Experiencias' }}">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título de sección</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $expSec?->title ?? 'Vive Bacalar' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Enlace a Comunidades</label>
                  <input type="text" class="mui-input" data-content="comunidades_href" value="{{ $expSec?->content['comunidades_href'] ?? '/pages/comunidades' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Texto botón de bloque</label>
                  <input type="text" class="mui-input" data-content="comunidades_cta" value="{{ $expSec?->content['comunidades_cta'] ?? 'Explorar comunidades' }}">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 7: BANNER COMPRAS Y SOUVENIRS
             ================================================================ -->
        @php $comprasSec = $sections->get('compras'); @endphp
        <div class="mui-module-panel" id="module-compras" data-section-slug="compras" data-section-name="Banner Compras">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-rose"><i class="bi bi-bag-heart-fill"></i></span>
                  <span>Sección 7: Banner Compras y Souvenirs</span>
                </h2>
                <p class="mui-card-desc">Cápsula destacada de navegación comercial.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="compras" {{ ($comprasSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Título de la cápsula</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $comprasSec?->title ?? 'Compras y Souvenirs' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Enlace destino</label>
                  <input type="text" class="mui-input" data-content="href" value="{{ $comprasSec?->content['href'] ?? '#' }}">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 8: MONUMENTOS HISTÓRICOS Y MODALES
             ================================================================ -->
        @php $monumentosSec = $sections->get('monumentos'); @endphp
        <div class="mui-module-panel" id="module-monumentos" data-section-slug="monumentos" data-section-name="Monumentos">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-purple"><i class="bi bi-geo-alt-fill"></i></span>
                  <span>Sección 8: Monumentos Históricos</span>
                </h2>
                <p class="mui-card-desc">Encabezado, tarjetas y contenido informativo de los modales.</p>
              </div>
              <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn-mui-tonal js-crud-open" data-entity="monument" data-mode="create">
                  <i class="bi bi-plus-lg"></i> Nuevo
                </button>
                <label class="mui-switch-wrap form-check form-switch">
                  <input class="form-check-input js-module-toggle" type="checkbox" data-target="monumentos" {{ ($monumentosSec?->is_visible ?? true) ? 'checked' : '' }}>
                  <span>Visible</span>
                </label>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" data-field="eyebrow" value="{{ $monumentosSec?->eyebrow ?? 'Patrimonio' }}">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título de sección</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $monumentosSec?->title ?? 'Monumentos históricos' }}">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Subtítulo</label>
                  <input type="text" class="mui-input" data-field="subtitle" value="{{ $monumentosSec?->subtitle ?? 'Tres sitios para entender la historia maya y colonial de Bacalar.' }}">
                </div>
              </div>
            </div>

            <div class="mui-item-list">
              @php
                $monumentRows = (isset($monuments) && $monuments->isNotEmpty()) ? $monuments : collect([
                  (object) ['id' => null, 'name' => 'Ichkabal', 'kicker' => 'Zona arqueológica', 'summary' => 'Ciudad maya de larga ocupación, rodeada de selva y cuerpos de agua.', 'image_path' => 'img/monuments/monument-ichkabal.webp'],
                  (object) ['id' => null, 'name' => 'Chacchoben', 'kicker' => 'Zona arqueológica', 'summary' => 'Centro ceremonial maya de la región de los lagos de Quintana Roo.', 'image_path' => 'img/monuments/monument-chacchoben.webp'],
                  (object) ['id' => null, 'name' => 'Fuerte San Felipe', 'kicker' => 'Monumento histórico', 'summary' => 'Fortaleza del siglo XVIII que protegió a Bacalar de los ataques piratas.', 'image_path' => 'img/monuments/monument-fuerte.webp'],
                ]);
              @endphp
              @foreach ($monumentRows as $monument)
                <div class="mui-list-row">
                  <div class="mui-row-main">
                    <img src="{{ asset($monument->image_path ?? 'img/monuments/monument-ichkabal.webp') }}" alt="{{ $monument->name }}" class="mui-media-thumb" style="width: 54px; height: 42px;">
                    <div>
                      <div class="fw-semibold small text-dark">{{ $monument->name }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">{{ $monument->kicker }} · Incluye tarjeta y modal</div>
                    </div>
                  </div>
                  <div class="mui-row-actions">
                    <button type="button" class="btn-mui-tonal js-crud-open"
                      data-entity="monument"
                      data-mode="edit"
                      data-id="{{ $monument->id }}"
                      data-title="{{ $monument->name }}"
                      data-kicker="{{ $monument->kicker ?? '' }}"
                      data-description="{{ $monument->summary ?? '' }}"
                      data-image="{{ $monument->image_path ?? '' }}">Editar modal</button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 9: GUÍA DE VIAJE Y MAPA
             ================================================================ -->
        @php $guiaSec = $sections->get('guia'); @endphp
        <div class="mui-module-panel" id="module-guia" data-section-slug="guia" data-section-name="Guía y Mapa">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-emerald"><i class="bi bi-map-fill"></i></span>
                  <span>Sección 9: Guía de Viaje y Mapa</span>
                </h2>
                <p class="mui-card-desc">Banner de consejos, sustentabilidad y composición del mapa.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="guia" {{ ($guiaSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Título del banner</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $guiaSec?->title ?? 'Consejos y recomendaciones' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Coordenadas / Enlace del mapa</label>
                  <input type="text" class="mui-input" data-content="coordinates" value="{{ $guiaSec?->content['coordinates'] ?? '18.6783° N, 88.3924° W' }}">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Mensaje de sustentabilidad</label>
                  <textarea class="mui-textarea" rows="3" data-field="subtitle">{{ $guiaSec?->subtitle ?? 'Ayúdanos a conservar los estromatolitos y la claridad de la laguna usando bloqueador biodegradable.' }}</textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 10: FOOTER Y REDES SOCIALES
             ================================================================ -->
        @php $footerSec = $sections->get('footer'); @endphp
        <div class="mui-module-panel" id="module-footer" data-section-slug="footer" data-section-name="Footer y Redes">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-slate"><i class="bi bi-layout-three-columns"></i></span>
                  <span>Sección 10: Footer y Redes Sociales</span>
                </h2>
                <p class="mui-card-desc">Marca, lema, enlaces sociales y texto legal del pie de página.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="footer" {{ ($footerSec?->is_visible ?? true) ? 'checked' : '' }}>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Marca</label>
                  <input type="text" class="mui-input" data-field="title" value="{{ $footerSec?->title ?? 'Bacalar' }}">
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Tagline</label>
                  <input type="text" class="mui-input" data-field="eyebrow" value="{{ $footerSec?->eyebrow ?? 'Pueblo Mágico' }}">
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Año legal</label>
                  <input type="text" class="mui-input" data-content="year" value="{{ $footerSec?->content['year'] ?? '2026' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Lema</label>
                  <input type="text" class="mui-input" data-field="subtitle" value="{{ $footerSec?->subtitle ?? 'Siete colores, una historia viva.' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Frase CTA superior</label>
                  <input type="text" class="mui-input" data-content="cta_text" value="{{ $footerSec?->content['cta_text'] ?? 'Tu siguiente historia comienza frente a la laguna.' }}">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">URL Instagram</label>
                  <input type="url" class="mui-input" data-content="instagram_url" value="{{ $footerSec?->content['instagram_url'] ?? '#' }}" placeholder="https://instagram.com/...">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">URL X (Twitter)</label>
                  <input type="url" class="mui-input" data-content="x_url" value="{{ $footerSec?->content['x_url'] ?? '#' }}" placeholder="https://x.com/...">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Texto legal / Créditos</label>
                  <input type="text" class="mui-input" data-content="legal" value="{{ $footerSec?->content['legal'] ?? 'Bacalar Tourism. Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.' }}">
                </div>
              </div>
            </div>
          </div>
        </div>

      </section>
    </div>

  </main>

  <!-- Modal CRUD para Cenotes, Monumentos y Galería -->
  <div class="modal fade" id="crudItemModal" tabindex="-1" aria-labelledby="crudModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
        <div class="modal-header border-bottom-0 pb-1">
          <h5 class="modal-title fw-bold" id="crudModalTitle">Editar elemento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="crudModalForm">
          <div class="modal-body pt-2">
            <div class="mui-field">
              <label class="mui-label" for="crudFieldTitle">Nombre / Título</label>
              <input type="text" id="crudFieldTitle" class="mui-input" required>
            </div>
            <div class="mui-field d-none" id="crudKickerWrap">
              <label class="mui-label" for="crudFieldKicker">Categoría / Kicker</label>
              <input type="text" id="crudFieldKicker" class="mui-input">
            </div>
            <div class="mui-field" id="crudImageWrap">
              <label class="mui-label" for="crudFieldImage">Ruta de imagen</label>
              <input type="text" id="crudFieldImage" class="mui-input" placeholder="img/...">
            </div>
            <div class="mui-field" id="crudDescWrap">
              <label class="mui-label" for="crudFieldDesc">Descripción / Resumen</label>
              <textarea id="crudFieldDesc" class="mui-textarea" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer border-top-0 pt-0 justify-content-between">
            <button type="button" class="btn btn-outline-danger btn-sm d-none" id="btnCrudDelete">
              <i class="bi bi-trash3"></i> Eliminar
            </button>
            <div class="ms-auto d-flex gap-2">
              <button type="button" class="btn-mui-outlined" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn-mui-contained">Guardar</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Snackbar Material UI -->
  <div class="mui-snackbar" id="muiSnackbar" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill text-info"></i>
    <span id="muiSnackbarText">Cambios guardados.</span>
  </div>

  <!-- Bootstrap 5.3 JavaScript Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const railButtons = document.querySelectorAll('.mui-rail-btn');
      const panels = document.querySelectorAll('.mui-module-panel');
      const toggles = document.querySelectorAll('.js-module-toggle');
      const snackbar = document.getElementById('muiSnackbar');
      const snackbarText = document.getElementById('muiSnackbarText');
      const saveBtn = document.getElementById('btnSaveMockup');
      let snackTimeout;

      function showSnackbar(message) {
        snackbarText.textContent = message;
        snackbar.classList.add('show');
        clearTimeout(snackTimeout);
        snackTimeout = setTimeout(function () {
          snackbar.classList.remove('show');
        }, 3200);
      }

      async function apiRequest(url, method, payload) {
        const res = await fetch(url, {
          method: method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: payload !== undefined ? JSON.stringify(payload) : undefined
        });
        const data = await res.json().catch(function () { return {}; });
        if (!res.ok) {
          throw new Error(data.message || 'Error al procesar la solicitud.');
        }
        return data;
      }

      // Cambio modular de sección
      railButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const target = btn.getAttribute('data-module');
          railButtons.forEach(function (b) {
            b.classList.remove('active');
            b.setAttribute('aria-selected', 'false');
          });
          panels.forEach(function (p) { p.classList.remove('active'); });

          btn.classList.add('active');
          btn.setAttribute('aria-selected', 'true');
          document.getElementById('module-' + target)?.classList.add('active');
        });
      });

      // Visibilidad de módulo (PATCH real)
      toggles.forEach(function (toggle) {
        const target = toggle.getAttribute('data-target');
        const dot = document.querySelector('[data-dot="' + target + '"]');
        if (dot) {
          dot.classList.toggle('is-hidden', !toggle.checked);
        }

        toggle.addEventListener('change', async function () {
          if (dot) {
            dot.classList.toggle('is-hidden', !toggle.checked);
            dot.title = toggle.checked ? 'Visible' : 'Oculto';
          }
          try {
            const data = await apiRequest('/admin/pagina-principal/secciones/' + target + '/visibilidad', 'PATCH', {
              is_visible: toggle.checked
            });
            showSnackbar(data.message || 'Visibilidad actualizada.');
          } catch (err) {
            showSnackbar(err.message);
          }
        });
      });

      // Guardar sección activa (PUT real)
      if (saveBtn) {
        saveBtn.addEventListener('click', async function () {
          const activePanel = document.querySelector('.mui-module-panel.active');
          if (!activePanel) return;

          const slug = activePanel.getAttribute('data-section-slug');
          const name = activePanel.getAttribute('data-section-name');
          const toggle = activePanel.querySelector('.js-module-toggle');
          const payload = {
            name: name,
            is_visible: toggle ? toggle.checked : true,
            content: {}
          };

          activePanel.querySelectorAll('[data-field]').forEach(function (el) {
            payload[el.getAttribute('data-field')] = el.value;
          });
          activePanel.querySelectorAll('[data-content]').forEach(function (el) {
            payload.content[el.getAttribute('data-content')] = el.value;
          });

          try {
            const data = await apiRequest('/admin/pagina-principal/secciones/' + slug, 'PUT', payload);
            showSnackbar(data.message || 'Sección guardada.');
          } catch (err) {
            showSnackbar(err.message);
          }
        });
      }

      // CRUD Enlaces de navegación
      function bindNavRow(row) {
        const id = row.getAttribute('data-link-id');
        const saveRowBtn = row.querySelector('.js-nav-save');
        const deleteRowBtn = row.querySelector('.js-nav-delete');
        const activeCheck = row.querySelector('.js-nav-active');

        async function saveLink() {
          const label = row.querySelector('.js-nav-label')?.value.trim();
          const href = row.querySelector('.js-nav-href')?.value.trim() || '#';
          const isActive = activeCheck ? activeCheck.checked : true;
          if (!label) {
            showSnackbar('La etiqueta del enlace no puede estar vacía.');
            return;
          }
          try {
            if (id) {
              const data = await apiRequest('/admin/pagina-principal/enlaces/' + id, 'PUT', { label, href, is_active: isActive });
              showSnackbar(data.message);
            } else {
              const data = await apiRequest('/admin/pagina-principal/enlaces', 'POST', { label, href, is_active: isActive });
              if (data.link?.id) row.setAttribute('data-link-id', data.link.id);
              showSnackbar(data.message);
            }
          } catch (err) {
            showSnackbar(err.message);
          }
        }

        saveRowBtn?.addEventListener('click', saveLink);
        activeCheck?.addEventListener('change', saveLink);
        deleteRowBtn?.addEventListener('click', async function () {
          const currentId = row.getAttribute('data-link-id');
          if (!currentId) {
            row.remove();
            return;
          }
          try {
            const data = await apiRequest('/admin/pagina-principal/enlaces/' + currentId, 'DELETE');
            row.remove();
            showSnackbar(data.message);
          } catch (err) {
            showSnackbar(err.message);
          }
        });
      }

      document.querySelectorAll('.js-nav-row').forEach(bindNavRow);

      document.getElementById('btnAddNavLink')?.addEventListener('click', async function () {
        try {
          const data = await apiRequest('/admin/pagina-principal/enlaces', 'POST', {
            label: 'Nuevo enlace',
            href: '#',
            is_active: true
          });
          const list = document.getElementById('navLinksList');
          const row = document.createElement('div');
          row.className = 'mui-list-row js-nav-row';
          row.setAttribute('data-link-id', data.link.id);
          row.innerHTML = `
            <div class="mui-row-main">
              <i class="bi bi-grip-vertical mui-drag-handle"></i>
              <div class="row g-2 flex-grow-1">
                <div class="col-12 col-sm-6"><input type="text" class="mui-input py-1 js-nav-label" value="${data.link.label}"></div>
                <div class="col-12 col-sm-6"><input type="text" class="mui-input py-1 js-nav-href" value="${data.link.href}"></div>
              </div>
            </div>
            <div class="mui-row-actions">
              <label class="mui-switch-wrap form-check form-switch me-1"><input class="form-check-input js-nav-active" type="checkbox" checked></label>
              <button type="button" class="btn-mui-icon js-nav-save" title="Guardar enlace"><i class="bi bi-check2"></i></button>
              <button type="button" class="btn-mui-icon js-nav-delete" title="Eliminar"><i class="bi bi-trash3"></i></button>
            </div>`;
          list.appendChild(row);
          bindNavRow(row);
          showSnackbar(data.message);
        } catch (err) {
          showSnackbar(err.message);
        }
      });

      // Modal CRUD para Cenotes, Monumentos y Galería
      const crudModalEl = document.getElementById('crudItemModal');
      const crudModal = crudModalEl ? new bootstrap.Modal(crudModalEl) : null;
      let crudState = { entity: '', mode: 'create', id: '' };

      const endpointMap = {
        cenote: '/admin/pagina-principal/cenotes',
        monument: '/admin/pagina-principal/monumentos',
        gallery: '/admin/pagina-principal/galeria'
      };

      document.querySelectorAll('.js-crud-open').forEach(function (btn) {
        btn.addEventListener('click', function () {
          crudState = {
            entity: btn.getAttribute('data-entity'),
            mode: btn.getAttribute('data-mode'),
            id: btn.getAttribute('data-id') || ''
          };

          const isMonument = crudState.entity === 'monument';
          document.getElementById('crudModalTitle').textContent =
            (crudState.mode === 'create' ? 'Nuevo ' : 'Editar ') +
            (crudState.entity === 'cenote' ? 'Cenote' : isMonument ? 'Monumento' : 'Imagen de Galería');

          document.getElementById('crudFieldTitle').value = btn.getAttribute('data-title') || '';
          document.getElementById('crudFieldImage').value = btn.getAttribute('data-image') || '';
          document.getElementById('crudFieldKicker').value = btn.getAttribute('data-kicker') || '';
          document.getElementById('crudFieldDesc').value =
            btn.getAttribute('data-description') || btn.getAttribute('data-caption') || '';

          document.getElementById('crudKickerWrap').classList.toggle('d-none', !isMonument);
          document.getElementById('btnCrudDelete').classList.toggle('d-none', !crudState.id);
          crudModal?.show();
        });
      });

      document.getElementById('crudModalForm')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const base = endpointMap[crudState.entity];
        const url = crudState.mode === 'edit' && crudState.id ? `${base}/${crudState.id}` : base;
        const method = crudState.mode === 'edit' && crudState.id ? 'PUT' : 'POST';

        const titleVal = document.getElementById('crudFieldTitle').value.trim();
        const imgVal = document.getElementById('crudFieldImage').value.trim();
        const descVal = document.getElementById('crudFieldDesc').value.trim();

        const payload = crudState.entity === 'gallery'
          ? { title: titleVal, image_path: imgVal || 'img/gallery/gallery-laguna-aerea.webp', caption: descVal }
          : crudState.entity === 'monument'
            ? { name: titleVal, kicker: document.getElementById('crudFieldKicker').value.trim(), summary: descVal, image_path: imgVal }
            : { name: titleVal, description: descVal, image_path: imgVal };

        try {
          const data = await apiRequest(url, method, payload);
          crudModal?.hide();
          showSnackbar(data.message || 'Guardado correctamente.');
          setTimeout(function () { window.location.reload(); }, 650);
        } catch (err) {
          showSnackbar(err.message);
        }
      });

      document.getElementById('btnCrudDelete')?.addEventListener('click', async function () {
        if (!crudState.id) return;
        const base = endpointMap[crudState.entity];
        try {
          const data = await apiRequest(`${base}/${crudState.id}`, 'DELETE');
          crudModal?.hide();
          showSnackbar(data.message || 'Eliminado correctamente.');
          setTimeout(function () { window.location.reload(); }, 650);
        } catch (err) {
          showSnackbar(err.message);
        }
      });

      // Acciones pendientes (subida de archivos locales)
      document.querySelectorAll('.js-mock-action').forEach(function (el) {
        el.addEventListener('click', function () {
          showSnackbar(el.getAttribute('data-msg') || 'Acción ejecutada.');
        });
      });
    });
  </script>
</body>
</html>

