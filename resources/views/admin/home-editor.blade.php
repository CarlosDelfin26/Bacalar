<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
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
        <div class="mui-module-panel active" id="module-hero">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="hero" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-h1">Título oculto SEO (H1)</label>
                  <input type="text" id="hero-h1" class="mui-input" value="Bacalar — Pueblo Mágico | Laguna de los Siete Colores">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-cta-text">Texto del botón CTA</label>
                  <input type="text" id="hero-cta-text" class="mui-input" value="Descubrir Bacalar">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-cta-link">Destino del botón CTA</label>
                  <input type="text" id="hero-cta-link" class="mui-input" value="#sec-nav">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label" for="hero-video">Ruta de video de fondo (opcional)</label>
                  <input type="text" id="hero-video" class="mui-input" value="videos/hero/hero-bg.mp4" placeholder="videos/hero/hero-bg.mp4">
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
        <div class="mui-module-panel" id="module-nav">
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
                <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Nuevo enlace agregado (maqueta)">
                  <i class="bi bi-plus-lg"></i> Añadir enlace
                </button>
                <label class="mui-switch-wrap form-check form-switch">
                  <input class="form-check-input js-module-toggle" type="checkbox" data-target="nav" checked>
                  <span>Visible</span>
                </label>
              </div>
            </div>

            <div class="mui-item-list">
              @php
                $navLinks = [
                  ['label' => 'Galería', 'href' => '#galeria'],
                  ['label' => 'Naturaleza', 'href' => '#naturaleza'],
                  ['label' => 'Cultura', 'href' => '#cultura'],
                  ['label' => 'Experiencias', 'href' => '#experiencias'],
                  ['label' => 'Comunidades', 'href' => '/pages/comunidades'],
                  ['label' => 'Compras y Souvenirs', 'href' => '#compras'],
                  ['label' => 'Monumentos', 'href' => '#monumentos'],
                  ['label' => 'Guía de viaje', 'href' => '#guia'],
                  ['label' => 'Consejos', 'href' => '#'],
                  ['label' => 'Gastronomía', 'href' => '#'],
                  ['label' => 'Actividades recreativas', 'href' => '#'],
                ];
              @endphp
              @foreach ($navLinks as $item)
                <div class="mui-list-row">
                  <div class="mui-row-main">
                    <i class="bi bi-grip-vertical mui-drag-handle"></i>
                    <div class="row g-2 flex-grow-1">
                      <div class="col-12 col-sm-6">
                        <input type="text" class="mui-input py-1" value="{{ $item['label'] }}" aria-label="Etiqueta">
                      </div>
                      <div class="col-12 col-sm-6">
                        <input type="text" class="mui-input py-1" value="{{ $item['href'] }}" aria-label="Destino">
                      </div>
                    </div>
                  </div>
                  <div class="mui-row-actions">
                    <label class="mui-switch-wrap form-check form-switch me-1" title="Activar enlace">
                      <input class="form-check-input" type="checkbox" checked>
                    </label>
                    <button type="button" class="btn-mui-icon js-mock-action" data-msg="Enlace eliminado (maqueta)" title="Eliminar">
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
        <div class="mui-module-panel" id="module-galeria">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="galeria" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow / Antetítulo</label>
                  <input type="text" class="mui-input" value="Galería">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título principal</label>
                  <input type="text" class="mui-input" value="Bacalar en imágenes">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Subtítulo descriptivo</label>
                  <textarea class="mui-textarea" rows="2">Postales de la laguna, su arquitectura y la vida cotidiana del Pueblo Mágico.</textarea>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="mui-label mb-0">Mosaicos de galería</span>
              <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Subir nueva foto a galería (maqueta)">
                <i class="bi bi-plus-lg"></i> Agregar imagen
              </button>
            </div>

            <div class="row g-2">
              @for ($i = 1; $i <= 4; $i++)
                <div class="col-12 col-sm-6">
                  <div class="mui-media-card">
                    <div class="mui-media-thumb d-flex align-items-center justify-content-center text-muted">
                      <i class="bi bi-image fs-4"></i>
                    </div>
                    <div class="mui-media-info">
                      <div class="mui-media-name">Mosaico #{{ $i }}</div>
                      <div class="mui-media-meta">Orden {{ $i }} · Alta resolución</div>
                    </div>
                    <button type="button" class="btn-mui-icon js-mock-action" data-msg="Editar mosaico #{{ $i }} (maqueta)">
                      <i class="bi bi-pencil"></i>
                    </button>
                  </div>
                </div>
              @endfor
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 4: NATURALEZA Y CENOTES
             ================================================================ -->
        <div class="mui-module-panel" id="module-naturaleza">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="naturaleza" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" value="Naturaleza">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título de la sección</label>
                  <input type="text" class="mui-input" value="La Laguna de los Siete Colores">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Descripción principal</label>
                  <textarea class="mui-textarea" rows="3">Sus diferentes profundidades, arenas blancas y corrientes subterráneas crean una paleta única de azules y turquesas.</textarea>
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
              <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Agregar nuevo cenote (maqueta)">
                <i class="bi bi-plus-lg"></i> Nuevo cenote
              </button>
            </div>

            <div class="mui-item-list">
              @foreach (['Cenote Azul', 'Cenote Cocalitos', 'Cenote Esmeralda'] as $cenote)
                <div class="mui-list-row">
                  <div class="mui-row-main">
                    <span class="mui-rail-icon color-teal"><i class="bi bi-droplet-fill"></i></span>
                    <div>
                      <div class="fw-semibold small text-dark">{{ $cenote }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">Tarjeta activa en sección Naturaleza</div>
                    </div>
                  </div>
                  <div class="mui-row-actions">
                    <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Editando {{ $cenote }} (maqueta)">Editar</button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 5: CULTURA E HISTORIA
             ================================================================ -->
        <div class="mui-module-panel" id="module-cultura">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="cultura" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" value="Cultura e historia">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título principal</label>
                  <input type="text" class="mui-input" value="Memoria viva de Bacalar">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Texto narrativo</label>
                  <textarea class="mui-textarea" rows="3">Desde antiguos asentamientos mayas hasta historias de piratas y tradiciones que perduran en su gente.</textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 6: EXPERIENCIAS Y COMUNIDADES
             ================================================================ -->
        <div class="mui-module-panel" id="module-experiencias">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="experiencias" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" value="Experiencias">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título de sección</label>
                  <input type="text" class="mui-input" value="Vive Bacalar">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Enlace a Comunidades</label>
                  <input type="text" class="mui-input" value="/pages/comunidades">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Texto botón de bloque</label>
                  <input type="text" class="mui-input" value="Explorar comunidades">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 7: BANNER COMPRAS Y SOUVENIRS
             ================================================================ -->
        <div class="mui-module-panel" id="module-compras">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="compras" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Título de la cápsula</label>
                  <input type="text" class="mui-input" value="Compras y Souvenirs">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Enlace destino</label>
                  <input type="text" class="mui-input" value="#">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 8: MONUMENTOS HISTÓRICOS Y MODALES
             ================================================================ -->
        <div class="mui-module-panel" id="module-monumentos">
          <div class="mui-card">
            <div class="mui-card-header">
              <div>
                <h2 class="mui-card-title">
                  <span class="mui-rail-icon color-purple"><i class="bi bi-geo-alt-fill"></i></span>
                  <span>Sección 8: Monumentos Históricos</span>
                </h2>
                <p class="mui-card-desc">Encabezado, tarjetas y contenido informativo de los modales.</p>
              </div>
              <label class="mui-switch-wrap form-check form-switch">
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="monumentos" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Eyebrow</label>
                  <input type="text" class="mui-input" value="Patrimonio">
                </div>
              </div>
              <div class="col-12 col-md-8">
                <div class="mui-field">
                  <label class="mui-label">Título de sección</label>
                  <input type="text" class="mui-input" value="Monumentos históricos">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Subtítulo</label>
                  <input type="text" class="mui-input" value="Tres sitios para entender la historia maya y colonial de Bacalar.">
                </div>
              </div>
            </div>

            <div class="mui-item-list">
              @php
                $monuments = [
                  ['name' => 'Ichkabal', 'kicker' => 'Zona arqueológica', 'img' => 'img/monuments/monument-ichkabal.webp'],
                  ['name' => 'Chacchoben', 'kicker' => 'Zona arqueológica', 'img' => 'img/monuments/monument-chacchoben.webp'],
                  ['name' => 'Fuerte San Felipe', 'kicker' => 'Monumento histórico', 'img' => 'img/monuments/monument-fuerte.webp'],
                ];
              @endphp
              @foreach ($monuments as $monument)
                <div class="mui-list-row">
                  <div class="mui-row-main">
                    <img src="{{ asset($monument['img']) }}" alt="{{ $monument['name'] }}" class="mui-media-thumb" style="width: 54px; height: 42px;">
                    <div>
                      <div class="fw-semibold small text-dark">{{ $monument['name'] }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">{{ $monument['kicker'] }} · Incluye tarjeta y modal</div>
                    </div>
                  </div>
                  <div class="mui-row-actions">
                    <button type="button" class="btn-mui-tonal js-mock-action" data-msg="Editor de modal {{ $monument['name'] }} (maqueta)">Editar modal</button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 9: GUÍA DE VIAJE Y MAPA
             ================================================================ -->
        <div class="mui-module-panel" id="module-guia">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="guia" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Título del banner</label>
                  <input type="text" class="mui-input" value="Consejos y recomendaciones">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Coordenadas / Enlace del mapa</label>
                  <input type="text" class="mui-input" value="18.6783° N, 88.3924° W">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Mensaje de sustentabilidad</label>
                  <textarea class="mui-textarea" rows="3">Ayúdanos a conservar los estromatolitos y la claridad de la laguna usando bloqueador biodegradable.</textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ================================================================
             MÓDULO 10: FOOTER Y REDES SOCIALES
             ================================================================ -->
        <div class="mui-module-panel" id="module-footer">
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
                <input class="form-check-input js-module-toggle" type="checkbox" data-target="footer" checked>
                <span>Visible</span>
              </label>
            </div>

            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Marca</label>
                  <input type="text" class="mui-input" value="Bacalar">
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Tagline</label>
                  <input type="text" class="mui-input" value="Pueblo Mágico">
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="mui-field">
                  <label class="mui-label">Año legal</label>
                  <input type="text" class="mui-input" value="2026">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Lema</label>
                  <input type="text" class="mui-input" value="Siete colores, una historia viva.">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">Frase CTA superior</label>
                  <input type="text" class="mui-input" value="Tu siguiente historia comienza frente a la laguna.">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">URL Instagram</label>
                  <input type="url" class="mui-input" value="#" placeholder="https://instagram.com/...">
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="mui-field">
                  <label class="mui-label">URL X (Twitter)</label>
                  <input type="url" class="mui-input" value="#" placeholder="https://x.com/...">
                </div>
              </div>
              <div class="col-12">
                <div class="mui-field">
                  <label class="mui-label">Texto legal / Créditos</label>
                  <input type="text" class="mui-input" value="Bacalar Tourism. Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.">
                </div>
              </div>
            </div>
          </div>
        </div>

      </section>
    </div>

  </main>

  <!-- Snackbar Material UI -->
  <div class="mui-snackbar" id="muiSnackbar" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill text-info"></i>
    <span id="muiSnackbarText">Cambios guardados en modo maqueta.</span>
  </div>

  <!-- Bootstrap 5.3 JavaScript Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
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
        }, 3000);
      }

      // Cambio modular de sección
      railButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const target = btn.getAttribute('data-module');

          railButtons.forEach(function (b) {
            b.classList.remove('active');
            b.setAttribute('aria-selected', 'false');
          });
          panels.forEach(function (p) {
            p.classList.remove('active');
          });

          btn.classList.add('active');
          btn.setAttribute('aria-selected', 'true');
          const activePanel = document.getElementById('module-' + target);
          if (activePanel) {
            activePanel.classList.add('active');
          }
        });
      });

      // Sincronización de visibilidad de módulo con indicador del rail
      toggles.forEach(function (toggle) {
        toggle.addEventListener('change', function () {
          const target = toggle.getAttribute('data-target');
          const dot = document.querySelector('[data-dot="' + target + '"]');
          if (dot) {
            dot.classList.toggle('is-hidden', !toggle.checked);
            dot.title = toggle.checked ? 'Visible' : 'Oculto';
          }
          showSnackbar(toggle.checked ? 'Sección activada en la maqueta.' : 'Sección ocultada en la maqueta.');
        });
      });

      // Acción de guardar maqueta
      if (saveBtn) {
        saveBtn.addEventListener('click', function () {
          showSnackbar('Maqueta actualizada correctamente (pendiente de conexión backend).');
        });
      }

      // Acciones interactivas simuladas
      document.querySelectorAll('.js-mock-action').forEach(function (el) {
        el.addEventListener('click', function () {
          showSnackbar(el.getAttribute('data-msg') || 'Acción de maqueta ejecutada.');
        });
      });
    });
  </script>
</body>
</html>

