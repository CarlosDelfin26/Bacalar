<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Editor de {{ $pageMeta['title'] }} — Bacalar Tourism</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <style>
    .subpage-switcher {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }
    .subpage-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.45rem 0.85rem;
      border-radius: 999px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      color: #334155;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.15s ease;
    }
    .subpage-pill:hover {
      border-color: #94a3b8;
      color: #0f172a;
      background: #f8fafc;
    }
    .subpage-pill.active {
      background: #0f172a;
      border-color: #0f172a;
      color: #ffffff;
    }
    .crud-item-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      overflow: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .crud-item-card:hover {
      border-color: #cbd5e1;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .crud-item-card.is-inactive {
      opacity: 0.62;
    }
    .crud-item-thumb {
      height: 148px;
      background: linear-gradient(135deg, #0b2545 0%, #20416b 100%);
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }
    .crud-item-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .crud-item-thumb-icon {
      font-size: 2rem;
      color: rgba(255, 255, 255, 0.88);
    }
    .crud-item-badge {
      position: absolute;
      top: 0.6rem;
      left: 0.6rem;
      font-size: 0.7rem;
      font-weight: 600;
      padding: 0.22rem 0.55rem;
      border-radius: 999px;
      background: rgba(15, 23, 42, 0.78);
      color: #ffffff;
      backdrop-filter: blur(4px);
      max-width: calc(100% - 3rem);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .crud-item-order-badge {
      position: absolute;
      top: 0.6rem;
      right: 0.6rem;
      font-size: 0.7rem;
      font-weight: 700;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.92);
      color: #0f172a;
      box-shadow: 0 2px 8px rgba(0,0,0,0.18);
    }
    .crud-item-body {
      padding: 0.95rem 1rem;
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.35rem;
    }
    .crud-item-title {
      font-size: 0.98rem;
      font-weight: 700;
      color: #0f172a;
      margin: 0;
    }
    .crud-item-desc {
      font-size: 0.8rem;
      color: #64748b;
      margin: 0;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .crud-item-meta {
      font-size: 0.74rem;
      color: #475569;
      margin-top: auto;
      padding-top: 0.45rem;
      display: flex;
      flex-direction: column;
      gap: 0.2rem;
    }
    .crud-item-footer {
      padding: 0.6rem 0.85rem;
      border-top: 1px solid #f1f5f9;
      background: #f8fafc;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.4rem;
    }
    .crud-empty-state {
      text-align: center;
      padding: 2rem 1rem;
      border: 1px dashed #cbd5e1;
      border-radius: 14px;
      color: #64748b;
      font-size: 0.88rem;
    }
    /* ========================================================================
       JERARQUÍA VISUAL Y CONTRASTE EN FORMULARIOS Y MODALES DE EDICIÓN
       ======================================================================== */
    .mui-card .mui-label,
    #subpageCrudModal .mui-label {
      font-size: 0.86rem;
      font-weight: 700;
      text-transform: none;
      letter-spacing: -0.005em;
      color: #0b2545;
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }
    .field-req-badge {
      font-size: 0.68rem;
      font-weight: 700;
      padding: 0.1rem 0.42rem;
      border-radius: 999px;
      background: #e0f2fe;
      color: #0369a1;
    }
    .field-hint {
      display: block;
      font-size: 0.76rem;
      font-weight: 400;
      color: #64748b;
      margin-bottom: 6px;
      line-height: 1.35;
    }
    .mui-card .mui-input,
    .mui-card .mui-textarea,
    .mui-card .mui-select,
    #subpageCrudModal .mui-input,
    #subpageCrudModal .mui-textarea,
    #subpageCrudModal .mui-select {
      background: #ffffff;
      border: 1.5px solid #94a3b8;
      border-radius: 10px;
      padding: 10px 13px;
      font-size: 0.94rem;
      font-weight: 500;
      line-height: 1.5;
      color: #0f172a;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .mui-card .mui-input::placeholder,
    .mui-card .mui-textarea::placeholder,
    #subpageCrudModal .mui-input::placeholder,
    #subpageCrudModal .mui-textarea::placeholder {
      color: #94a3b8;
      font-weight: 400;
    }
    .mui-card .mui-input:focus,
    .mui-card .mui-textarea:focus,
    .mui-card .mui-select:focus,
    #subpageCrudModal .mui-input:focus,
    #subpageCrudModal .mui-textarea:focus,
    #subpageCrudModal .mui-select:focus {
      background: #ffffff;
      border-color: #0284c7;
      box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18);
    }
    .img-picker-box {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      padding: 0.7rem;
      border: 1.5px dashed #cbd5e1;
      border-radius: 12px;
      background: #ffffff;
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .img-picker-box.is-dragover {
      border-color: #0284c7;
      background: #f0f9ff;
    }
    .img-picker-box.is-uploading {
      opacity: 0.75;
      pointer-events: none;
    }
    .img-picker-stats {
      margin-top: 0.4rem;
      font-size: 0.74rem;
      font-weight: 600;
      color: #047857;
      background: #ecfdf5;
      border: 1px solid #a7f3d0;
      border-radius: 8px;
      padding: 0.28rem 0.6rem;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }
    .img-picker-stats:empty {
      display: none;
    }
    .img-picker-preview {
      width: 78px;
      height: 58px;
      border-radius: 8px;
      background: #0b2545;
      overflow: hidden;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: rgba(255,255,255,0.65);
    }
    .img-picker-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .img-picker-controls {
      flex: 1;
      min-width: 0;
      display: flex;
      gap: 0.5rem;
      align-items: center;
      flex-wrap: wrap;
    }
    .img-picker-controls .mui-input {
      flex: 1;
      min-width: 170px;
      background: #ffffff;
    }
    /* Estilo limpio del modal CRUD */
    .crud-modal-shell {
      border: 0;
      border-radius: 18px;
      overflow: hidden;
      background: #f1f5f9;
      color: #0f172a;
    }
    .crud-modal-header {
      background: linear-gradient(135deg, #0b2545 0%, #163a63 100%);
      color: #ffffff;
      padding: 1.15rem 1.5rem;
      border-bottom: 0;
    }
    .crud-modal-header .modal-title {
      color: #ffffff;
      font-size: 1.15rem;
      font-weight: 700;
      margin: 0;
    }
    .crud-modal-subtitle {
      color: rgba(255, 255, 255, 0.78);
      font-size: 0.8rem;
      margin: 0.2rem 0 0;
    }
    .crud-modal-tabs {
      display: flex;
      gap: 0.45rem;
      flex-wrap: wrap;
      padding: 0.85rem 1.5rem 0.75rem;
      background: #ffffff;
      border-bottom: 1px solid #e2e8f0;
    }
    .crud-modal-tab-btn {
      border: 1.5px solid #cbd5e1;
      background: #f8fafc;
      color: #334155;
      font-size: 0.83rem;
      font-weight: 600;
      padding: 0.45rem 0.95rem;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .crud-modal-tab-btn:hover {
      background: #e2e8f0;
      color: #0f172a;
    }
    .crud-modal-tab-btn.active {
      background: #0b2545;
      border-color: #0b2545;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(11, 37, 69, 0.2);
    }
    .crud-modal-body {
      padding: 1.35rem 1.5rem;
      background: #f1f5f9;
      max-height: 62vh;
      overflow-y: auto;
    }
    .crud-field-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 0.95rem 1.05rem;
      height: 100%;
    }
    .crud-modal-footer {
      background: #ffffff;
      border-top: 1px solid #e2e8f0;
      padding: 0.95rem 1.5rem;
    }
    .crud-tab-pane {
      display: none;
    }
    .crud-tab-pane.active {
      display: block;
    }
    .icon-picker-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 0.4rem;
      margin-top: 0.6rem;
    }
    .icon-picker-btn {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      border: 1.5px solid #cbd5e1;
      background: #f8fafc;
      color: #0b2545;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.05rem;
      cursor: pointer;
      transition: all 0.14s ease;
    }
    .icon-picker-btn:hover {
      background: #e0f2fe;
      border-color: #0284c7;
    }
    .icon-picker-btn.active {
      background: #0b2545;
      border-color: #0b2545;
      color: #ffffff;
    }
    .icon-picker-row {
      display: flex;
      align-items: center;
      gap: 0.65rem;
    }
    .icon-picker-preview {
      width: 44px;
      height: 44px;
      border-radius: 11px;
      background: #0b2545;
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      flex-shrink: 0;
    }
    /* Vista previa de modal estilo Comunidades */
    .preview-comm-grid {
      display: grid;
      grid-template-columns: 5fr 7fr;
      overflow: hidden;
      border-radius: 16px;
    }
    @media (max-width: 767px) {
      .preview-comm-grid { grid-template-columns: 1fr; }
    }
    .preview-comm-photo {
      position: relative;
      min-height: 320px;
      background: #0b2545;
    }
    .preview-comm-photo img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .preview-comm-shade {
      position: absolute;
      inset: 0;
      background: linear-gradient(0deg, rgba(6,22,44,0.88) 0%, rgba(6,22,44,0.22) 55%, transparent 100%);
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 1.25rem;
    }
    .preview-comm-info {
      padding: 1.6rem;
      background: #ffffff;
      color: #33475e;
    }
    .preview-comm-detail {
      display: flex;
      gap: 0.75rem;
      padding: 0.65rem 0;
      border-top: 1px solid #e2e9f0;
      font-size: 0.86rem;
    }
    .preview-comm-detail:first-of-type { border-top: 0; }
    .preview-comm-detail .lab { flex: 0 0 38%; color: #64748b; }
    .preview-comm-detail .val { font-weight: 600; color: #0f172a; }
  </style>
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
        <a href="{{ route('admin.home.edit') }}" class="admin-nav-item">
          <i class="bi bi-layout-text-window-reverse"></i>
          <span>Página Principal</span>
        </a>
        @foreach ($allPages as $navSlug => $navMeta)
          <a href="{{ route('admin.pages.manage', $navSlug) }}" class="admin-nav-item {{ $navSlug === $slug ? 'active' : '' }}">
            <i class="bi {{ $navMeta['icon'] }}"></i>
            <span>{{ $navMeta['title'] }}</span>
          </a>
        @endforeach
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.index') }}" class="admin-logout-btn d-none d-md-inline-flex">
          <i class="bi bi-arrow-left"></i>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.logout') }}" class="admin-logout-btn" title="Salir">
          <i class="bi bi-box-arrow-right"></i>
          <span class="d-none d-sm-inline">Salir</span>
        </a>
      </div>
    </div>
  </nav>

  <!-- ========================================================================
       SIDEBAR OFFCANVAS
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
          <div class="sidebar-icon-box icon-dark-sky"><i class="bi bi-grid-fill"></i></div>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.home.edit') }}" class="sidebar-nav-item">
          <div class="sidebar-icon-box icon-dark-slate"><i class="bi bi-layout-text-window-reverse"></i></div>
          <span>Página Principal</span>
        </a>
      </div>

      <div class="sidebar-heading">Páginas Editables (CRUD)</div>
      <div class="sidebar-nav-list">
        @foreach ($allPages as $sideSlug => $sideMeta)
          <a href="{{ route('admin.pages.manage', $sideSlug) }}" class="sidebar-nav-item {{ $sideSlug === $slug ? 'active' : '' }}">
            <div class="sidebar-icon-box icon-dark-teal"><i class="bi {{ $sideMeta['icon'] }}"></i></div>
            <span>{{ $sideMeta['title'] }}</span>
          </a>
        @endforeach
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
       CONTENIDO PRINCIPAL DEL EDITOR MODULAR DE SUBPÁGINA
       ======================================================================== -->
  <main class="admin-main container-fluid px-3 px-sm-4 px-xl-5 py-3 py-md-4">

    <header class="admin-header-card mb-3">
      <div>
        <nav class="mui-breadcrumb" aria-label="Ruta de navegación">
          <a href="{{ route('admin.index') }}">Dashboard</a>
          <i class="bi bi-chevron-right" style="font-size: 0.68rem;"></i>
          <span>Páginas</span>
          <i class="bi bi-chevron-right" style="font-size: 0.68rem;"></i>
          <span>{{ $pageMeta['title'] }}</span>
        </nav>
        <h1 class="admin-header-title">
          <span>Editar {{ $pageMeta['title'] }}</span>
          <span class="admin-status-badge">
            <span class="admin-status-dot"></span>
            {{ $dbDriverLabel }}
          </span>
        </h1>
        <p class="admin-header-sub">
          {{ $pageMeta['subtitle'] }} · Vista: <code>{{ $pageMeta['view_file'] }}</code>
        </p>
      </div>

      <div class="mui-header-actions">
        <a href="{{ url($pageMeta['public_url']) }}" target="_blank" class="btn-mui-outlined">
          <i class="bi bi-eye"></i>
          <span>Ver página pública</span>
        </a>
        <button type="button" class="btn-mui-contained" id="btnSaveActiveSection">
          <i class="bi bi-check2-circle"></i>
          <span>Guardar sección</span>
        </button>
      </div>
    </header>

    <nav class="subpage-switcher" aria-label="Cambiar de subpágina">
      @foreach ($allPages as $pillSlug => $pillMeta)
        <a href="{{ route('admin.pages.manage', $pillSlug) }}" class="subpage-pill {{ $pillSlug === $slug ? 'active' : '' }}">
          <i class="bi {{ $pillMeta['icon'] }}"></i>
          <span>{{ $pillMeta['title'] }}</span>
        </a>
      @endforeach
    </nav>

    <div class="mui-editor-layout">

      <!-- Rail lateral de secciones -->
      <aside class="mui-section-rail" aria-label="Secciones de {{ $pageMeta['title'] }}">
        <h2 class="mui-rail-title">Módulos ({{ count($pageMeta['sections']) }})</h2>
        <div class="mui-rail-list" role="tablist">
          @foreach ($pageMeta['sections'] as $secSlug => $secDef)
            @php
              $secData = $sections->get($secSlug);
              $isVisible = $secData?->is_visible ?? true;
              $hasCol = isset($secDef['collection']);
              $colCount = $hasCol ? ($collections[$secDef['collection']]?->count() ?? 0) : null;
            @endphp
            <button
              type="button"
              class="mui-rail-btn {{ $loop->first ? 'active' : '' }}"
              data-module="{{ $secSlug }}"
              role="tab"
              aria-selected="{{ $loop->first ? 'true' : 'false' }}"
            >
              <span class="mui-rail-btn-left">
                <span class="mui-rail-icon {{ $secDef['color'] }}"><i class="bi {{ $secDef['icon'] }}"></i></span>
                <span>
                  {{ $loop->iteration }}. {{ $secDef['name'] }}
                  @if ($hasCol)
                    <small class="text-muted">({{ $colCount }})</small>
                  @endif
                </span>
              </span>
              <span class="mui-rail-dot {{ $isVisible ? '' : 'is-hidden' }}" data-dot="{{ $secSlug }}" title="{{ $isVisible ? 'Visible' : 'Oculto' }}"></span>
            </button>
          @endforeach
        </div>
      </aside>

      <!-- Superficie de edición modular -->
      <section class="mui-editor-surface" aria-label="Editor modular de sección">
        @foreach ($pageMeta['sections'] as $secSlug => $secDef)
          @php
            $secData = $sections->get($secSlug);
            $isVisible = $secData?->is_visible ?? true;
          @endphp

          <div
            class="mui-module-panel {{ $loop->first ? 'active' : '' }}"
            id="module-{{ $secSlug }}"
            data-section-slug="{{ $secSlug }}"
            data-section-name="{{ $secDef['name'] }}"
          >
            <!-- PROPIEDADES DE LA SECCIÓN -->
            <div class="mui-card">
              <div class="mui-card-header">
                <div>
                  <h2 class="mui-card-title">
                    <span class="mui-rail-icon {{ $secDef['color'] }}"><i class="bi {{ $secDef['icon'] }}"></i></span>
                    <span>Sección {{ $loop->iteration }}: {{ $secDef['name'] }}</span>
                  </h2>
                  <p class="mui-card-desc">{{ $secDef['desc'] }}</p>
                </div>
                <label class="mui-switch-wrap form-check form-switch">
                  <input
                    class="form-check-input js-section-toggle"
                    type="checkbox"
                    data-target="{{ $secSlug }}"
                    {{ $isVisible ? 'checked' : '' }}
                  >
                  <span>Visible</span>
                </label>
              </div>

              <div class="row g-3">
                @foreach ($secDef['fields'] as $field)
                  @php
                    $isContent = ($field['target'] ?? 'field') === 'content';
                    $val = $isContent
                      ? ($secData?->content[$field['key']] ?? $field['default'] ?? '')
                      : ($secData?->{$field['key']} ?? $field['default'] ?? '');
                    $inputId = "sec-{$secSlug}-{$field['key']}";
                    $fieldType = $field['type'] ?? 'text';
                  @endphp
                  <div class="{{ $field['col'] ?? 'col-12' }}">
                    <div class="mui-field">
                      <label class="mui-label" for="{{ $inputId }}">{{ $field['label'] }}</label>
                      @if ($fieldType === 'image')
                        @php
                          if ($val) {
                            if (\Illuminate\Support\Str::startsWith($val, ['http://', 'https://', '/', 'data:'])) {
                              $previewSrc = $val;
                            } elseif ($slug === 'gastronomia' && ! str_contains($val, '/')) {
                              $previewSrc = asset('img/gastronomia/' . $val);
                            } else {
                              $previewSrc = asset($val);
                            }
                          } else {
                            $previewSrc = '';
                          }
                        @endphp
                        <div class="img-picker-box js-img-picker" data-img-context="{{ $secSlug === 'hero' ? 'hero' : 'card' }}">
                          <div class="img-picker-preview">
                            @if ($previewSrc)
                              <img src="{{ $previewSrc }}" alt="Vista previa" class="js-img-preview" onerror="this.remove();">
                            @else
                              <i class="bi bi-image js-img-placeholder"></i>
                            @endif
                          </div>
                          <div class="img-picker-controls">
                            <input
                              type="text"
                              id="{{ $inputId }}"
                              class="mui-input js-img-input"
                              value="{{ $val }}"
                              placeholder="{{ $field['placeholder'] ?? 'img/...' }}"
                              @if ($isContent) data-content="{{ $field['key'] }}" @else data-field="{{ $field['key'] }}" @endif
                            >
                            <label class="btn-mui-tonal mb-0 js-img-upload-btn" style="cursor: pointer;">
                              <i class="bi bi-cloud-arrow-up"></i>
                              <span class="js-img-btn-text">Subir</span>
                              <input type="file" accept="image/*" class="d-none js-img-file">
                            </label>
                          </div>
                        </div>
                        <div class="img-picker-stats js-img-stats"></div>
                      @elseif ($fieldType === 'textarea')
                        <textarea
                          id="{{ $inputId }}"
                          class="mui-textarea"
                          rows="3"
                          placeholder="{{ $field['placeholder'] ?? '' }}"
                          @if ($isContent) data-content="{{ $field['key'] }}" @else data-field="{{ $field['key'] }}" @endif
                        >{{ $val }}</textarea>
                      @else
                        <input
                          type="{{ $fieldType }}"
                          id="{{ $inputId }}"
                          class="mui-input"
                          value="{{ $val }}"
                          placeholder="{{ $field['placeholder'] ?? '' }}"
                          @if ($isContent) data-content="{{ $field['key'] }}" @else data-field="{{ $field['key'] }}" @endif
                        >
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="d-flex justify-content-end mt-3">
                <button type="button" class="btn-mui-tonal js-save-section-inline">
                  <i class="bi bi-check2"></i>
                  <span>Guardar esta sección</span>
                </button>
              </div>
            </div>

            <!-- COLECCIÓN CRUD -->
            @if (isset($secDef['collection']) && isset($pageMeta['collections'][$secDef['collection']]))
              @php
                $colKey = $secDef['collection'];
                $colDef = $pageMeta['collections'][$colKey];
                $items = $collections[$colKey] ?? collect();
                $hasModalPreview = ! empty($colDef['modal_preview']);
              @endphp

              <div class="mui-card">
                <div class="mui-card-header">
                  <div>
                    <h3 class="mui-card-title">
                      <span class="mui-rail-icon {{ $secDef['color'] }}"><i class="bi bi-collection-fill"></i></span>
                      <span>{{ $colDef['label'] }} ({{ $items->count() }})</span>
                    </h3>
                    <p class="mui-card-desc">{{ $colDef['description'] }}</p>
                  </div>
                  <button
                    type="button"
                    class="btn-mui-contained js-crud-open"
                    data-mode="create"
                    data-collection="{{ $colKey }}"
                  >
                    <i class="bi bi-plus-lg"></i>
                    <span>Nuevo {{ $colDef['singular'] }}</span>
                  </button>
                </div>

                @if ($items->isEmpty())
                  <div class="crud-empty-state">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    No hay elementos registrados en <strong>{{ $colDef['label'] }}</strong>. Usa el botón superior para crear el primero.
                  </div>
                @elseif (($colDef['display'] ?? 'cards') === 'rows')
                  <div class="mui-item-list">
                    @foreach ($items as $item)
                      @php
                        $itemJson = json_encode([
                          'id' => $item->id,
                          'collection_key' => $colKey,
                          'title' => $item->title,
                          'subtitle' => $item->subtitle,
                          'category' => $item->category,
                          'description' => $item->description,
                          'image_path' => $item->image_path,
                          'link_url' => $item->link_url,
                          'meta' => $item->meta ?? [],
                          'is_active' => (bool) $item->is_active,
                          'sort_order' => $item->sort_order,
                        ], JSON_UNESCAPED_UNICODE);
                      @endphp
                      <div class="mui-list-row {{ $item->is_active ? '' : 'opacity-50' }}" data-item-id="{{ $item->id }}">
                        <div class="mui-row-main">
                          <span class="badge bg-light text-dark border">{{ $loop->iteration }}</span>
                          @if (! empty($item->image_path))
                            @php
                              $thumbSrc = \Illuminate\Support\Str::startsWith($item->image_path, ['http://', 'https://', '/'])
                                ? $item->image_path
                                : asset($item->image_path);
                            @endphp
                            <img src="{{ $thumbSrc }}" alt="" style="width: 36px; height: 36px; object-fit: cover; border-radius: 8px;" onerror="this.style.display='none';">
                          @endif
                          <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                              <span class="fw-semibold text-dark small">{{ $item->title }}</span>
                              @if (! empty($item->category))
                                <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 0.68rem;">{{ $item->category }}</span>
                              @endif
                            </div>
                            @if (! empty($item->subtitle) || ! empty($item->link_url))
                              <div class="text-muted" style="font-size: 0.8rem;">
                                <strong class="text-dark">{{ $item->subtitle }}</strong>
                                @if (! empty($item->link_url))
                                  <span class="ms-1 text-primary">{{ $item->link_url }}</span>
                                @endif
                              </div>
                            @endif
                            @if (! empty($item->description))
                              <div class="text-muted" style="font-size: 0.75rem;">{{ \Illuminate\Support\Str::limit($item->description, 90) }}</div>
                            @endif
                          </div>
                        </div>
                        <div class="mui-row-actions">
                          @if (! $loop->first)
                            <button type="button" class="btn-mui-icon js-item-reorder" title="Subir" data-id="{{ $item->id }}" data-dir="up"><i class="bi bi-arrow-up"></i></button>
                          @endif
                          @if (! $loop->last)
                            <button type="button" class="btn-mui-icon js-item-reorder" title="Bajar" data-id="{{ $item->id }}" data-dir="down"><i class="bi bi-arrow-down"></i></button>
                          @endif
                          <label class="mui-switch-wrap form-check form-switch me-1" title="Activar / ocultar">
                            <input class="form-check-input js-item-toggle" type="checkbox" data-id="{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }}>
                          </label>
                          <button type="button" class="btn-mui-icon js-crud-open" title="Editar" data-mode="edit" data-collection="{{ $colKey }}" data-item="{{ $itemJson }}"><i class="bi bi-pencil-square"></i></button>
                          <button type="button" class="btn-mui-icon js-item-delete" title="Eliminar" data-id="{{ $item->id }}" data-title="{{ $item->title }}"><i class="bi bi-trash3"></i></button>
                        </div>
                      </div>
                    @endforeach
                  </div>
                @else
                  <div class="row g-3">
                    @foreach ($items as $item)
                      @php
                        $itemJson = json_encode([
                          'id' => $item->id,
                          'collection_key' => $colKey,
                          'title' => $item->title,
                          'subtitle' => $item->subtitle,
                          'category' => $item->category,
                          'description' => $item->description,
                          'image_path' => $item->image_path,
                          'link_url' => $item->link_url,
                          'meta' => $item->meta ?? [],
                          'is_active' => (bool) $item->is_active,
                          'sort_order' => $item->sort_order,
                        ], JSON_UNESCAPED_UNICODE);

                        $thumbSrc = null;
                        if (! empty($item->image_path)) {
                          if (\Illuminate\Support\Str::startsWith($item->image_path, ['http://', 'https://', '/', 'data:'])) {
                            $thumbSrc = $item->image_path;
                          } elseif ($slug === 'gastronomia' && ! str_contains($item->image_path, '/')) {
                            $thumbSrc = asset('img/gastronomia/' . $item->image_path);
                          } else {
                            $thumbSrc = asset($item->image_path);
                          }
                        }
                        $iconClass = $item->meta['icon'] ?? null;
                      @endphp

                      <div class="col-12 col-md-6 col-xl-4">
                        <article class="crud-item-card {{ $item->is_active ? '' : 'is-inactive' }}" data-item-id="{{ $item->id }}">
                          <div class="crud-item-thumb">
                            @if ($thumbSrc)
                              <img src="{{ $thumbSrc }}" alt="{{ $item->title }}" onerror="this.style.display='none';">
                            @elseif ($iconClass)
                              <i class="bi {{ $iconClass }} crud-item-thumb-icon"></i>
                            @else
                              <i class="bi {{ $pageMeta['icon'] }} crud-item-thumb-icon"></i>
                            @endif

                            @if (! empty($item->category))
                              <span class="crud-item-badge">{{ $item->category }}</span>
                            @endif
                            <span class="crud-item-order-badge" title="Posición #{{ $loop->iteration }}">{{ $loop->iteration }}</span>
                          </div>

                          <div class="crud-item-body">
                            <h4 class="crud-item-title">{{ $item->title }}</h4>
                            <p class="crud-item-desc">{{ $item->subtitle ?: $item->description }}</p>

                            <div class="crud-item-meta">
                              @if (! empty($item->meta['ubicacion']))
                                <span><i class="bi bi-geo-alt me-1"></i>{{ $item->meta['ubicacion'] }}</span>
                              @elseif (! empty($item->meta['lugar']))
                                <span><i class="bi bi-geo-alt me-1"></i>{{ $item->meta['lugar'] }}</span>
                              @elseif (! empty($item->meta['ingredientes']))
                                <span><i class="bi bi-basket2 me-1"></i>{{ \Illuminate\Support\Str::limit($item->meta['ingredientes'], 55) }}</span>
                              @endif
                              @if (! empty($item->meta['recomendado']))
                                <span><i class="bi bi-star me-1"></i>{{ \Illuminate\Support\Str::limit($item->meta['recomendado'], 48) }}</span>
                              @endif
                            </div>
                          </div>

                          <div class="crud-item-footer">
                            <label class="mui-switch-wrap form-check form-switch mb-0">
                              <input class="form-check-input js-item-toggle" type="checkbox" data-id="{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }}>
                              <span style="font-size: 0.74rem;">{{ $item->is_active ? 'Activo' : 'Oculto' }}</span>
                            </label>
                            <div class="d-flex gap-1">
                              @if (! $loop->first)
                                <button type="button" class="btn-mui-icon js-item-reorder" title="Mover antes" data-id="{{ $item->id }}" data-dir="up"><i class="bi bi-arrow-left"></i></button>
                              @endif
                              @if (! $loop->last)
                                <button type="button" class="btn-mui-icon js-item-reorder" title="Mover después" data-id="{{ $item->id }}" data-dir="down"><i class="bi bi-arrow-right"></i></button>
                              @endif
                              @if ($hasModalPreview)
                                <button type="button" class="btn-mui-icon js-modal-preview" title="Vista previa del modal" data-preview-type="{{ $colDef['modal_preview'] }}" data-item="{{ $itemJson }}"><i class="bi bi-window-stack"></i></button>
                              @endif
                              <button type="button" class="btn-mui-icon js-crud-open" title="Editar tarjeta y modal" data-mode="edit" data-collection="{{ $colKey }}" data-item="{{ $itemJson }}"><i class="bi bi-pencil-square"></i></button>
                              <button type="button" class="btn-mui-icon js-item-delete" title="Eliminar" data-id="{{ $item->id }}" data-title="{{ $item->title }}"><i class="bi bi-trash3"></i></button>
                            </div>
                          </div>
                        </article>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
            @endif

          </div>
        @endforeach
      </section>

    </div>
  </main>

  <!-- ========================================================================
       MODAL DINÁMICO CRUD (TARJETA + MODAL + SUBIDA DE IMÁGENES)
       ======================================================================== -->
  <div class="modal fade" id="subpageCrudModal" tabindex="-1" aria-labelledby="crudModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
      <div class="modal-content shadow-lg crud-modal-shell">
        <div class="modal-header crud-modal-header">
          <div>
            <h5 class="modal-title" id="crudModalTitle">Editar elemento</h5>
            <p class="crud-modal-subtitle" id="crudModalSubtitle">Modifica el contenido y guarda para reflejar los cambios en la página.</p>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="crud-modal-tabs d-none" id="crudModalTabs" role="tablist"></div>

        <form id="subpageCrudForm" novalidate>
          <div class="modal-body crud-modal-body">
            <div id="crudDynamicFields"></div>
            <div class="crud-field-card mt-3 d-flex align-items-center justify-content-between">
              <div>
                <div class="fw-bold text-dark" style="font-size: 0.88rem;">Visibilidad en la página pública</div>
                <div class="text-muted" style="font-size: 0.76rem;">Desactívalo para ocultarlo temporalmente sin perder su información.</div>
              </div>
              <label class="mui-switch-wrap form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="crudFieldActive" checked>
                <span class="fw-semibold text-dark" style="font-size: 0.84rem;">Visible</span>
              </label>
            </div>
          </div>
          <div class="modal-footer crud-modal-footer justify-content-between">
            <button type="button" class="btn btn-outline-danger btn-sm d-none" id="btnCrudModalDelete">
              <i class="bi bi-trash3"></i> Eliminar
            </button>
            <div class="ms-auto d-flex gap-2">
              <button type="button" class="btn-mui-outlined" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn-mui-contained">
                <i class="bi bi-check2-circle"></i> Guardar cambios
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ========================================================================
       MODAL DE VISTA PREVIA EN VIVO (COMUNIDADES)
       ======================================================================== -->
  <div class="modal fade" id="communityPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 bg-transparent shadow-lg">
        <div class="preview-comm-grid">
          <div class="preview-comm-photo">
            <img id="prevCommImg" src="" alt="">
            <div class="preview-comm-shade">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 id="prevCommTitle" class="m-0 text-uppercase" style="font-family: Georgia, serif; font-size: 1.5rem;"></h3>
                <button type="button" class="btn btn-sm btn-outline-light rounded-circle" data-bs-dismiss="modal" aria-label="Cerrar" style="width: 34px; height: 34px;">✕</button>
              </div>
              <p id="prevCommSummary" class="mb-0 small" style="color: rgba(255,255,255,0.86);"></p>
            </div>
          </div>
          <div class="preview-comm-info">
            <p id="prevCommDesc" class="mb-3" style="font-size: 0.92rem; line-height: 1.65;"></p>
            <div class="preview-comm-detail">
              <span class="lab" id="prevCommLabelTipo">Tipo:</span>
              <span class="val" id="prevCommTipo"></span>
            </div>
            <div class="preview-comm-detail">
              <span class="lab" id="prevCommLabelUbicacion">Ubicación:</span>
              <span class="val" id="prevCommUbicacion"></span>
            </div>
            <div class="preview-comm-detail">
              <span class="lab" id="prevCommLabelRecomendado">Recomendado para:</span>
              <span class="val" id="prevCommRecomendado"></span>
            </div>
            <div class="preview-comm-detail d-none" id="prevCommExtraRow">
              <span class="lab" id="prevCommExtraLabel"></span>
              <span class="val" id="prevCommExtraValue"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Snackbar Material UI -->
  <div class="mui-snackbar" id="muiSnackbar" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill text-info"></i>
    <span id="muiSnackbarText">Guardado.</span>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const pageSlug = @json($slug);
      const assetBase = @json(asset(''));
      const collectionsSchema = @json($pageMeta['collections']);
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      const railButtons = document.querySelectorAll('.mui-rail-btn');
      const panels = document.querySelectorAll('.mui-module-panel');
      const snackbar = document.getElementById('muiSnackbar');
      const snackbarText = document.getElementById('muiSnackbarText');
      let snackTimeout;

      function showSnackbar(message) {
        snackbarText.textContent = message;
        snackbar.classList.add('show');
        clearTimeout(snackTimeout);
        snackTimeout = setTimeout(function () {
          snackbar.classList.remove('show');
        }, 3200);
      }

      function resolveImageUrl(path) {
        const clean = String(path || '').trim();
        if (!clean) return '';
        if (/^(https?:\/\/|\/|data:)/i.test(clean)) return clean;
        if (pageSlug === 'gastronomia' && !clean.includes('/')) {
          return assetBase.replace(/\/$/, '') + '/img/gastronomia/' + clean;
        }
        return assetBase.replace(/\/$/, '') + '/' + clean.replace(/^\//, '');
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
          const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
          throw new Error(firstError || data.message || 'Error al procesar la solicitud.');
        }
        return data;
      }

      async function uploadImageFile(file, context) {
        if (!file.type || !file.type.startsWith('image/')) {
          throw new Error('Selecciona un archivo de imagen válido (JPG, PNG, WEBP, GIF, AVIF).');
        }
        if (file.size > 15 * 1024 * 1024) {
          throw new Error('La imagen supera el límite máximo de 15 MB.');
        }

        const fd = new FormData();
        fd.append('image', file);
        fd.append('context', context || 'card');
        const res = await fetch(`/admin/paginas/${pageSlug}/upload`, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: fd
        });
        const data = await res.json().catch(function () { return {}; });
        if (!res.ok) {
          const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
          throw new Error(firstError || data.message || 'No se pudo subir y optimizar la imagen.');
        }
        return data;
      }

      function bindImagePicker(box) {
        const textInput = box.querySelector('.js-img-input');
        const fileInput = box.querySelector('.js-img-file');
        const previewWrap = box.querySelector('.img-picker-preview');
        const btnText = box.querySelector('.js-img-btn-text');
        const statsEl = box.parentElement?.querySelector('.js-img-stats');
        const context = box.getAttribute('data-img-context') || 'card';

        function updatePreview(path) {
          const url = resolveImageUrl(path);
          if (url) {
            previewWrap.innerHTML = `<img src="${url}" alt="Vista previa" onerror="this.parentElement.innerHTML='<i class=\\'bi bi-image\\'></i>';">`;
          } else {
            previewWrap.innerHTML = '<i class="bi bi-image"></i>';
          }
        }

        async function processSelectedFile(file) {
          if (!file) return;
          box.classList.add('is-uploading');
          if (btnText) btnText.textContent = 'Optimizando...';
          try {
            showSnackbar('Convirtiendo y optimizando a WebP...');
            const data = await uploadImageFile(file, context);
            if (textInput) {
              textInput.value = data.path;
              updatePreview(data.path);
            }
            if (statsEl) {
              const saved = data.saved_percent > 0 ? ` · -${data.saved_percent}% (antes ${data.human_original})` : '';
              statsEl.innerHTML = `<i class="bi bi-check-circle-fill"></i> WebP · ${data.human_optimized} · ${data.width}×${data.height}${saved}`;
            }
            showSnackbar(data.message || 'Imagen optimizada a WebP.');
          } catch (err) {
            showSnackbar(err.message);
          } finally {
            box.classList.remove('is-uploading');
            if (btnText) btnText.textContent = 'Subir';
            if (fileInput) fileInput.value = '';
          }
        }

        textInput?.addEventListener('input', function () {
          updatePreview(textInput.value);
        });

        fileInput?.addEventListener('change', function () {
          processSelectedFile(fileInput.files?.[0]);
        });

        // Drag & drop directo sobre el selector
        ['dragenter', 'dragover'].forEach(function (ev) {
          box.addEventListener(ev, function (e) {
            e.preventDefault();
            e.stopPropagation();
            box.classList.add('is-dragover');
          });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
          box.addEventListener(ev, function (e) {
            e.preventDefault();
            e.stopPropagation();
            box.classList.remove('is-dragover');
          });
        });
        box.addEventListener('drop', function (e) {
          const droppedFile = e.dataTransfer?.files?.[0];
          if (droppedFile) processSelectedFile(droppedFile);
        });
      }

      // Activar pickers de imagen en secciones
      document.querySelectorAll('.js-img-picker').forEach(bindImagePicker);

      // Restaurar pestaña activa tras recarga
      const savedTab = sessionStorage.getItem('subpage_tab_' + pageSlug);
      if (savedTab) {
        const targetBtn = document.querySelector('.mui-rail-btn[data-module="' + savedTab + '"]');
        if (targetBtn) {
          railButtons.forEach(function (b) { b.classList.remove('active'); b.setAttribute('aria-selected', 'false'); });
          panels.forEach(function (p) { p.classList.remove('active'); });
          targetBtn.classList.add('active');
          targetBtn.setAttribute('aria-selected', 'true');
          document.getElementById('module-' + savedTab)?.classList.add('active');
        }
      }

      // Cambio modular de sección
      railButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const target = btn.getAttribute('data-module');
          sessionStorage.setItem('subpage_tab_' + pageSlug, target);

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

      // Visibilidad de sección (PATCH)
      document.querySelectorAll('.js-section-toggle').forEach(function (toggle) {
        toggle.addEventListener('change', async function () {
          const secSlug = toggle.getAttribute('data-target');
          const dot = document.querySelector('[data-dot="' + secSlug + '"]');
          if (dot) {
            dot.classList.toggle('is-hidden', !toggle.checked);
            dot.title = toggle.checked ? 'Visible' : 'Oculto';
          }
          try {
            const data = await apiRequest(
              `/admin/paginas/${pageSlug}/secciones/${secSlug}/visibilidad`,
              'PATCH',
              { is_visible: toggle.checked }
            );
            showSnackbar(data.message || 'Visibilidad actualizada.');
          } catch (err) {
            toggle.checked = !toggle.checked;
            showSnackbar(err.message);
          }
        });
      });

      // Guardar sección activa (PUT)
      async function saveActiveSection() {
        const activePanel = document.querySelector('.mui-module-panel.active');
        if (!activePanel) return;

        const secSlug = activePanel.getAttribute('data-section-slug');
        const secName = activePanel.getAttribute('data-section-name');
        const toggle = activePanel.querySelector('.js-section-toggle');
        const payload = {
          name: secName,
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
          const data = await apiRequest(`/admin/paginas/${pageSlug}/secciones/${secSlug}`, 'PUT', payload);
          showSnackbar(data.message || 'Sección guardada.');
        } catch (err) {
          showSnackbar(err.message);
        }
      }

      document.getElementById('btnSaveActiveSection')?.addEventListener('click', saveActiveSection);
      document.querySelectorAll('.js-save-section-inline').forEach(function (btn) {
        btn.addEventListener('click', saveActiveSection);
      });

      // Toggle rápido de estado activo/oculto en elementos
      document.querySelectorAll('.js-item-toggle').forEach(function (toggle) {
        toggle.addEventListener('change', async function () {
          const itemId = toggle.getAttribute('data-id');
          if (!itemId) return;
          const card = toggle.closest('.crud-item-card, .mui-list-row');
          try {
            const data = await apiRequest(`/admin/paginas/${pageSlug}/elementos/${itemId}/estado`, 'PATCH', {
              is_active: toggle.checked
            });
            card?.classList.toggle('is-inactive', !toggle.checked);
            card?.classList.toggle('opacity-50', !toggle.checked);
            const labelSpan = toggle.parentElement?.querySelector('span');
            if (labelSpan) labelSpan.textContent = toggle.checked ? 'Activo' : 'Oculto';
            showSnackbar(data.message || 'Estado actualizado.');
          } catch (err) {
            toggle.checked = !toggle.checked;
            showSnackbar(err.message);
          }
        });
      });

      // Reordenar elementos (PATCH orden)
      document.querySelectorAll('.js-item-reorder').forEach(function (btn) {
        btn.addEventListener('click', async function () {
          const itemId = btn.getAttribute('data-id');
          const direction = btn.getAttribute('data-dir');
          if (!itemId || !direction) return;
          try {
            const data = await apiRequest(`/admin/paginas/${pageSlug}/elementos/${itemId}/orden`, 'PATCH', { direction });
            showSnackbar(data.message || 'Orden actualizado.');
            setTimeout(function () { window.location.reload(); }, 300);
          } catch (err) {
            showSnackbar(err.message);
          }
        });
      });

      // Eliminar rápido desde tarjeta/fila
      document.querySelectorAll('.js-item-delete').forEach(function (btn) {
        btn.addEventListener('click', async function () {
          const itemId = btn.getAttribute('data-id');
          const title = btn.getAttribute('data-title') || 'este elemento';
          if (!itemId) return;
          if (!confirm(`¿Seguro que deseas eliminar "${title}"? Esta acción no se puede deshacer.`)) {
            return;
          }
          try {
            const data = await apiRequest(`/admin/paginas/${pageSlug}/elementos/${itemId}`, 'DELETE');
            showSnackbar(data.message || 'Elemento eliminado.');
            setTimeout(function () { window.location.reload(); }, 450);
          } catch (err) {
            showSnackbar(err.message);
          }
        });
      });

      // Vista previa del modal (Comunidades y Platillos de Gastronomía)
      const previewModalEl = document.getElementById('communityPreviewModal');
      const previewModal = previewModalEl ? new bootstrap.Modal(previewModalEl) : null;

      document.querySelectorAll('.js-modal-preview').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const item = JSON.parse(btn.getAttribute('data-item') || '{}');
          const previewType = btn.getAttribute('data-preview-type') || 'comunidades';
          const meta = item.meta || {};
          const extraRow = document.getElementById('prevCommExtraRow');

          if (previewType === 'platillo') {
            const imgPath = meta.modal_imagen || item.image_path || 'cochinita-pibil.webp';
            document.getElementById('prevCommImg').src = resolveImageUrl(imgPath);
            document.getElementById('prevCommImg').alt = item.title || '';
            document.getElementById('prevCommTitle').textContent = item.title || '';
            document.getElementById('prevCommSummary').textContent = item.category || 'Cocina tradicional';
            document.getElementById('prevCommDesc').textContent = item.description || item.subtitle || '';

            document.getElementById('prevCommLabelTipo').textContent = 'Categoría:';
            document.getElementById('prevCommTipo').textContent = item.category || 'Cocina regional';
            document.getElementById('prevCommLabelUbicacion').textContent = document.getElementById('sec-platillos-modal_label_ing')?.value || 'Ingredientes habituales:';
            document.getElementById('prevCommUbicacion').textContent = meta.ingredientes || 'Ingredientes regionales';
            document.getElementById('prevCommLabelRecomendado').textContent = 'Resumen tarjeta:';
            document.getElementById('prevCommRecomendado').textContent = item.subtitle || '';

            if (meta.origen) {
              document.getElementById('prevCommExtraLabel').textContent = 'Recomendación:';
              document.getElementById('prevCommExtraValue').textContent = meta.origen;
              extraRow.classList.remove('d-none');
            } else {
              extraRow.classList.add('d-none');
            }
          } else if (previewType === 'actividad') {
            const imgPath = meta.modal_imagen || item.image_path || 'img/imagens_actividades_recreativas/cart_A-R/Cart-1.webp';
            document.getElementById('prevCommImg').src = resolveImageUrl(imgPath);
            document.getElementById('prevCommImg').alt = item.title || '';
            document.getElementById('prevCommTitle').textContent = meta.modal_titulo || item.title || '';
            document.getElementById('prevCommSummary').textContent = item.subtitle || '';
            document.getElementById('prevCommDesc').textContent = item.description || item.subtitle || '';

            document.getElementById('prevCommLabelTipo').textContent = (document.getElementById('sec-actividades-label_fecha')?.value || 'Fecha') + ':';
            document.getElementById('prevCommTipo').textContent = meta.fecha || 'Todo el año';
            document.getElementById('prevCommLabelUbicacion').textContent = (document.getElementById('sec-actividades-label_lugar')?.value || 'Lugar') + ':';
            document.getElementById('prevCommUbicacion').textContent = meta.lugar || 'Laguna de Bacalar';
            document.getElementById('prevCommLabelRecomendado').textContent = (document.getElementById('sec-actividades-label_participantes')?.value || 'Participantes') + ':';
            document.getElementById('prevCommRecomendado').textContent = meta.participantes || 'Familias y grupos';

            document.getElementById('prevCommExtraLabel').textContent = (document.getElementById('sec-actividades-label_tipo')?.value || 'Tipo de actividad') + ':';
            document.getElementById('prevCommExtraValue').textContent = meta.tipo_actividad || 'Recreativa y turística';
            extraRow.classList.remove('d-none');
          } else if (previewType === 'souvenir') {
            const imgPath = meta.modal_imagen || item.image_path || 'img/compras_souvenirs/imagen1.1.jpg';
            document.getElementById('prevCommImg').src = resolveImageUrl(imgPath);
            document.getElementById('prevCommImg').alt = item.title || '';
            document.getElementById('prevCommTitle').textContent = item.title || '';
            document.getElementById('prevCommSummary').textContent = item.subtitle || '';
            document.getElementById('prevCommDesc').textContent = item.description || item.subtitle || '';

            document.getElementById('prevCommLabelTipo').textContent = document.getElementById('sec-catalogo-label_tipo')?.value || 'Tipo:';
            document.getElementById('prevCommTipo').textContent = item.category || 'Artesanía';
            document.getElementById('prevCommLabelUbicacion').textContent = document.getElementById('sec-catalogo-label_ubicacion')?.value || 'Ubicación:';
            document.getElementById('prevCommUbicacion').textContent = meta.ubicacion || 'Bacalar';
            document.getElementById('prevCommLabelRecomendado').textContent = document.getElementById('sec-catalogo-label_recomendado')?.value || 'Recomendado para:';
            document.getElementById('prevCommRecomendado').textContent = meta.recomendado || 'Artesanías, Historia y Cultura';

            if (meta.estado) {
              document.getElementById('prevCommExtraLabel').textContent = 'Estado:';
              document.getElementById('prevCommExtraValue').textContent = meta.estado;
              extraRow.classList.remove('d-none');
            } else {
              extraRow.classList.add('d-none');
            }
          } else if (previewType === 'festividad') {
            const imgPath = meta.modal_imagen || item.image_path || 'img/culture/fest-san-joaquin.webp';
            document.getElementById('prevCommImg').src = resolveImageUrl(imgPath);
            document.getElementById('prevCommImg').alt = item.title || '';
            document.getElementById('prevCommTitle').textContent = item.title || '';
            document.getElementById('prevCommSummary').textContent = item.category || 'Festividad';
            document.getElementById('prevCommDesc').textContent = item.description || item.subtitle || '';

            document.getElementById('prevCommLabelTipo').textContent = 'Fecha / Temporada:';
            document.getElementById('prevCommTipo').textContent = item.category || 'Anual';
            document.getElementById('prevCommLabelUbicacion').textContent = 'Sede / Lugar:';
            document.getElementById('prevCommUbicacion').textContent = meta.ubicacion || 'Bacalar';
            document.getElementById('prevCommLabelRecomendado').textContent = 'Resumen tarjeta:';
            document.getElementById('prevCommRecomendado').textContent = item.subtitle || '';

            if (meta.actividades) {
              document.getElementById('prevCommExtraLabel').textContent = 'Actividades:';
              document.getElementById('prevCommExtraValue').textContent = meta.actividades;
              extraRow.classList.remove('d-none');
            } else {
              extraRow.classList.add('d-none');
            }
          } else {
            const imgPath = meta.modal_imagen || item.image_path || 'img/comunidades/bacalar.webp';
            document.getElementById('prevCommImg').src = resolveImageUrl(imgPath);
            document.getElementById('prevCommImg').alt = meta.alt || item.title || '';
            document.getElementById('prevCommTitle').textContent = meta.modal_titulo || item.title || '';
            document.getElementById('prevCommSummary').textContent = meta.modal_resumen || item.subtitle || '';
            document.getElementById('prevCommDesc').textContent = item.description || item.subtitle || '';

            document.getElementById('prevCommLabelTipo').textContent = document.getElementById('sec-encabezado-modal_label_tipo')?.value || 'Tipo:';
            document.getElementById('prevCommLabelUbicacion').textContent = document.getElementById('sec-encabezado-modal_label_ubicacion')?.value || 'Ubicación:';
            document.getElementById('prevCommLabelRecomendado').textContent = document.getElementById('sec-encabezado-modal_label_recomendado')?.value || 'Recomendado para:';

            document.getElementById('prevCommTipo').textContent = item.category || 'Comunidad';
            document.getElementById('prevCommUbicacion').textContent = meta.ubicacion || 'Municipio de Bacalar';
            document.getElementById('prevCommRecomendado').textContent = meta.recomendado || 'Turismo comunitario';

            if (meta.extra_label && meta.extra_value) {
              document.getElementById('prevCommExtraLabel').textContent = meta.extra_label;
              document.getElementById('prevCommExtraValue').textContent = meta.extra_value;
              extraRow.classList.remove('d-none');
            } else {
              extraRow.classList.add('d-none');
            }
          }

          previewModal?.show();
        });
      });

      // Modal dinámico CRUD (Crear / Editar / Eliminar)
      const modalEl = document.getElementById('subpageCrudModal');
      const crudModal = modalEl ? new bootstrap.Modal(modalEl) : null;
      const fieldsContainer = document.getElementById('crudDynamicFields');
      const tabsContainer = document.getElementById('crudModalTabs');
      const activeCheckbox = document.getElementById('crudFieldActive');
      const deleteModalBtn = document.getElementById('btnCrudModalDelete');

      let crudState = { mode: 'create', collection: '', id: null };

      function escapeHtml(str) {
        return String(str ?? '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function buildFieldCol(field, itemData) {
        const colDiv = document.createElement('div');
        const isFullWidth = field.type === 'textarea' || field.type === 'image' || field.type === 'icon';
        colDiv.className = isFullWidth ? 'col-12' : 'col-12 col-md-6';

        const rawVal = itemData
          ? (field.target === 'meta' ? (itemData.meta?.[field.key] ?? '') : (itemData[field.key] ?? ''))
          : '';

        const reqAttr = field.required ? 'required' : '';
        const placeholderAttr = field.placeholder ? `placeholder="${escapeHtml(field.placeholder)}"` : '';
        let inputHtml = '';

        if (field.type === 'icon') {
          const iconPresets = [
            'bi-car-front-fill', 'bi-sun-fill', 'bi-cloud-rain-fill', 'bi-bicycle',
            'bi-heart-fill', 'bi-geo-alt-fill', 'bi-shield-check', 'bi-water',
            'bi-compass-fill', 'bi-clock-fill', 'bi-info-circle-fill', 'bi-camera-fill',
            'bi-tree-fill', 'bi-bandaid-fill', 'bi-cash-coin', 'bi-luggage-fill',
            'bi-telephone-fill', 'bi-exclamation-triangle-fill', 'bi-leaf-fill', 'bi-star-fill'
          ];
          const currentIcon = rawVal || 'bi-info-circle-fill';
          const btnsHtml = iconPresets.map(function (ic) {
            const active = ic === currentIcon ? 'active' : '';
            return `<button type="button" class="icon-picker-btn js-icon-choice ${active}" data-icon="${ic}" title="${ic}"><i class="bi ${ic}"></i></button>`;
          }).join('');
          inputHtml = `
            <div class="js-icon-picker">
              <div class="icon-picker-row">
                <div class="icon-picker-preview js-icon-preview"><i class="bi ${escapeHtml(currentIcon)}"></i></div>
                <input type="text" class="mui-input js-icon-input" data-crud-key="${field.key}" data-crud-target="${field.target}" value="${escapeHtml(rawVal)}" ${reqAttr} ${placeholderAttr}>
              </div>
              <div class="icon-picker-grid">${btnsHtml}</div>
            </div>
          `;
        } else if (field.type === 'image') {
          const previewUrl = resolveImageUrl(rawVal);
          const previewInner = previewUrl
            ? `<img src="${escapeHtml(previewUrl)}" alt="Vista previa" onerror="this.parentElement.innerHTML='<i class=\\'bi bi-image\\'></i>';">`
            : '<i class="bi bi-image"></i>';
          const imgCtx = field.key === 'modal_imagen'
            ? 'modal'
            : (crudState.collection === 'conducta' ? 'icon' : 'card');
          inputHtml = `
            <div class="img-picker-box js-crud-img-picker" data-img-context="${imgCtx}">
              <div class="img-picker-preview">${previewInner}</div>
              <div class="img-picker-controls">
                <input type="text" class="mui-input js-img-input" data-crud-key="${field.key}" data-crud-target="${field.target}" value="${escapeHtml(rawVal)}" ${reqAttr} ${placeholderAttr}>
                <label class="btn-mui-tonal mb-0 js-img-upload-btn" style="cursor: pointer;">
                  <i class="bi bi-cloud-arrow-up"></i>
                  <span class="js-img-btn-text">Subir</span>
                  <input type="file" accept="image/*" class="d-none js-img-file">
                </label>
              </div>
            </div>
            <div class="img-picker-stats js-img-stats"></div>
          `;
        } else if (field.type === 'textarea') {
          inputHtml = `<textarea class="mui-textarea" rows="3" data-crud-key="${field.key}" data-crud-target="${field.target}" ${reqAttr} ${placeholderAttr}>${escapeHtml(rawVal)}</textarea>`;
        } else if (field.type === 'select' && field.options) {
          const opts = Object.entries(field.options).map(function ([val, label]) {
            const sel = String(rawVal) === String(val) ? 'selected' : '';
            return `<option value="${escapeHtml(val)}" ${sel}>${escapeHtml(label)}</option>`;
          }).join('');
          inputHtml = `<select class="mui-select" data-crud-key="${field.key}" data-crud-target="${field.target}" ${reqAttr}>${opts}</select>`;
        } else {
          inputHtml = `<input type="${field.type || 'text'}" class="mui-input" data-crud-key="${field.key}" data-crud-target="${field.target}" value="${escapeHtml(rawVal)}" ${reqAttr} ${placeholderAttr}>`;
        }

        const badgeHtml = field.required ? '<span class="field-req-badge">Obligatorio</span>' : '';
        const hintLinkHtml = field.hint_link && field.hint_link.url
          ? ` <a href="${escapeHtml(field.hint_link.url)}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none" style="color: #0284c7;">${escapeHtml(field.hint_link.label || 'Ver más →')}</a>`
          : '';
        const hintHtml = field.hint ? `<span class="field-hint">${escapeHtml(field.hint)}${hintLinkHtml}</span>` : '';

        colDiv.innerHTML = `
          <div class="crud-field-card">
            <label class="mui-label">${escapeHtml(field.label)} ${badgeHtml}</label>
            ${hintHtml}
            ${inputHtml}
          </div>
        `;
        return colDiv;
      }

      function activateCrudTab(tabIndex) {
        tabsContainer.querySelectorAll('.crud-modal-tab-btn').forEach(function (b, idx) {
          b.classList.toggle('active', idx === tabIndex);
          b.setAttribute('aria-selected', idx === tabIndex ? 'true' : 'false');
        });
        fieldsContainer.querySelectorAll('.crud-tab-pane').forEach(function (p, idx) {
          p.classList.toggle('active', idx === tabIndex);
        });
      }

      function renderCrudFields(colKey, itemData) {
        const schema = collectionsSchema[colKey];
        if (!schema) return;

        fieldsContainer.innerHTML = '';
        tabsContainer.innerHTML = '';

        // Agrupar campos si tienen propiedad "group"
        const groups = [];
        const groupMap = {};
        (schema.fields || []).forEach(function (field) {
          const gName = field.group || 'General';
          if (!groupMap[gName]) {
            groupMap[gName] = { name: gName, fields: [] };
            groups.push(groupMap[gName]);
          }
          groupMap[gName].fields.push(field);
        });

        const useTabs = groups.length > 1;
        tabsContainer.classList.toggle('d-none', !useTabs);

        const tabIcons = ['bi-card-heading', 'bi-window-stack', 'bi-sliders'];

        groups.forEach(function (grp, idx) {
          if (useTabs) {
            const tabBtn = document.createElement('button');
            tabBtn.type = 'button';
            tabBtn.className = 'crud-modal-tab-btn' + (idx === 0 ? ' active' : '');
            tabBtn.setAttribute('role', 'tab');
            tabBtn.setAttribute('aria-selected', idx === 0 ? 'true' : 'false');
            tabBtn.innerHTML = `<i class="bi ${tabIcons[idx] || 'bi-folder'}"></i><span>${idx + 1}. ${escapeHtml(grp.name)}</span>`;
            tabBtn.addEventListener('click', function () { activateCrudTab(idx); });
            tabsContainer.appendChild(tabBtn);
          }

          const pane = document.createElement('div');
          pane.className = useTabs ? ('crud-tab-pane' + (idx === 0 ? ' active' : '')) : '';
          pane.setAttribute('data-tab-index', String(idx));

          const row = document.createElement('div');
          row.className = 'row g-3';
          grp.fields.forEach(function (field) {
            row.appendChild(buildFieldCol(field, itemData));
          });

          pane.appendChild(row);
          fieldsContainer.appendChild(pane);
        });

        fieldsContainer.querySelectorAll('.js-crud-img-picker').forEach(bindImagePicker);
        fieldsContainer.querySelectorAll('.js-icon-picker').forEach(function (wrap) {
          const input = wrap.querySelector('.js-icon-input');
          const preview = wrap.querySelector('.js-icon-preview');
          const choices = wrap.querySelectorAll('.js-icon-choice');

          function syncIcon(val) {
            const cls = String(val || 'bi-info-circle-fill').trim();
            preview.innerHTML = `<i class="bi ${escapeHtml(cls)}"></i>`;
            choices.forEach(function (c) {
              c.classList.toggle('active', c.getAttribute('data-icon') === cls);
            });
          }

          choices.forEach(function (btn) {
            btn.addEventListener('click', function () {
              const chosen = btn.getAttribute('data-icon');
              if (input) input.value = chosen;
              syncIcon(chosen);
            });
          });
          input?.addEventListener('input', function () { syncIcon(input.value); });
        });
      }

      document.querySelectorAll('.js-crud-open').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const mode = btn.getAttribute('data-mode');
          const collection = btn.getAttribute('data-collection');
          const rawItem = btn.getAttribute('data-item');
          const itemData = rawItem ? JSON.parse(rawItem) : null;
          const schema = collectionsSchema[collection];

          crudState = {
            mode: mode,
            collection: collection,
            id: itemData?.id || null
          };

          document.getElementById('crudModalTitle').textContent =
            (mode === 'create' ? 'Nuevo ' : 'Editar ') + (schema?.singular || 'Elemento') +
            (itemData?.title ? `: ${itemData.title}` : '');
          document.getElementById('crudModalSubtitle').textContent =
            schema?.description || 'Completa los campos y guarda los cambios.';

          renderCrudFields(collection, itemData);
          activeCheckbox.checked = itemData ? Boolean(itemData.is_active) : true;
          deleteModalBtn.classList.toggle('d-none', !crudState.id);
          crudModal?.show();
        });
      });

      document.getElementById('subpageCrudForm')?.addEventListener('submit', async function (e) {
        e.preventDefault();

        // Validar campos obligatorios y saltar automáticamente a su pestaña si falta alguno
        const requiredFields = fieldsContainer.querySelectorAll('[data-crud-key][required]');
        for (const el of requiredFields) {
          if (!el.value.trim()) {
            const pane = el.closest('.crud-tab-pane');
            if (pane) {
              activateCrudTab(parseInt(pane.getAttribute('data-tab-index') || '0', 10));
            }
            el.focus();
            showSnackbar('Completa los campos obligatorios antes de guardar.');
            return;
          }
        }

        const payload = {
          is_active: activeCheckbox.checked,
          meta: {}
        };

        fieldsContainer.querySelectorAll('[data-crud-key]').forEach(function (el) {
          const key = el.getAttribute('data-crud-key');
          const target = el.getAttribute('data-crud-target');
          const val = el.value.trim();
          if (target === 'meta') {
            payload.meta[key] = val;
          } else {
            payload[key] = val;
          }
        });

        const isEdit = crudState.mode === 'edit' && crudState.id;
        const url = isEdit
          ? `/admin/paginas/${pageSlug}/elementos/${crudState.id}`
          : `/admin/paginas/${pageSlug}/elementos/${crudState.collection}`;
        const method = isEdit ? 'PUT' : 'POST';

        try {
          const data = await apiRequest(url, method, payload);
          crudModal?.hide();
          showSnackbar(data.message || 'Guardado correctamente.');
          setTimeout(function () { window.location.reload(); }, 450);
        } catch (err) {
          showSnackbar(err.message);
        }
      });

      deleteModalBtn?.addEventListener('click', async function () {
        if (!crudState.id) return;
        if (!confirm('¿Seguro que deseas eliminar este elemento?')) return;
        try {
          const data = await apiRequest(`/admin/paginas/${pageSlug}/elementos/${crudState.id}`, 'DELETE');
          crudModal?.hide();
          showSnackbar(data.message || 'Eliminado correctamente.');
          setTimeout(function () { window.location.reload(); }, 450);
        } catch (err) {
          showSnackbar(err.message);
        }
      });
    });
  </script>
</body>
</html>
