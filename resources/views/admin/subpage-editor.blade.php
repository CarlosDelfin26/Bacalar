<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Administrar {{ $pageMeta['title'] }} — Bacalar Tourism</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

  <nav class="admin-navbar sticky-top">
    <div class="container-fluid px-lg-4 d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.index') }}" class="admin-brand">
          <i class="bi bi-compass"></i>
          <span>Admin</span>
        </a>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.index') }}" class="admin-logout-btn">
          <i class="bi bi-arrow-left"></i>
          <span>Volver al Dashboard</span>
        </a>
      </div>
    </div>
  </nav>

  <main class="admin-main container-fluid px-3 px-sm-4 px-xl-5 py-3 py-md-4">

    <header class="admin-header-card mb-3 mb-md-4">
      <div>
        <nav class="mui-breadcrumb" aria-label="Ruta">
          <a href="{{ route('admin.index') }}">Dashboard</a>
          <i class="bi bi-chevron-right" style="font-size: 0.68rem;"></i>
          <span>Subpáginas</span>
          <i class="bi bi-chevron-right" style="font-size: 0.68rem;"></i>
          <span>{{ $pageMeta['title'] }}</span>
        </nav>
        <h1 class="admin-header-title">
          <span>{{ $pageMeta['title'] }}</span>
          <span class="admin-status-badge">
            <span class="admin-status-dot"></span>
            {{ $fileReady ? 'Página activa' : 'Contenido pendiente (0 bytes)' }}
          </span>
        </h1>
        <p class="admin-header-sub">{{ $pageMeta['subtitle'] }}</p>
      </div>

      <div class="mui-header-actions">
        <a href="{{ url($pageMeta['public_url']) }}" target="_blank" class="btn-mui-outlined">
          <i class="bi bi-eye"></i>
          <span>Abrir página</span>
        </a>
        <button type="button" class="btn-mui-contained" id="btnSaveSubpage">
          <i class="bi bi-check2-circle"></i>
          <span>Guardar cambios</span>
        </button>
      </div>
    </header>

    <div class="mui-editor-layout">
      <aside class="mui-section-rail" aria-label="Páginas del equipo">
        <h2 class="mui-rail-title">Páginas del equipo</h2>
        <div class="mui-rail-list">
          @foreach ($allPages as $itemSlug => $item)
            <a href="{{ route('admin.pages.manage', $itemSlug) }}" class="mui-rail-btn text-decoration-none {{ $itemSlug === $slug ? 'active' : '' }}">
              <span class="mui-rail-btn-left">
                <span class="mui-rail-icon {{ $item['color'] }}"><i class="bi {{ $item['icon'] }}"></i></span>
                <span>{{ $item['title'] }}</span>
              </span>
            </a>
          @endforeach
        </div>
      </aside>

      <section class="mui-editor-surface">
        <div class="mui-card">
          <div class="mui-card-header">
            <div>
              <h2 class="mui-card-title">
                <span class="mui-rail-icon {{ $pageMeta['color'] }}"><i class="bi {{ $pageMeta['icon'] }}"></i></span>
                <span>Configuración de {{ $pageMeta['title'] }}</span>
              </h2>
              <p class="mui-card-desc">Archivo en proyecto: <code>{{ $pageMeta['view_file'] }}</code></p>
            </div>
            <label class="mui-switch-wrap form-check form-switch">
              <input class="form-check-input" type="checkbox" id="subpageVisible" {{ ($record?->is_visible ?? true) ? 'checked' : '' }}>
              <span>Visible</span>
            </label>
          </div>

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <div class="mui-field">
                <label class="mui-label" for="subpageTitle">Título de la página</label>
                <input type="text" id="subpageTitle" class="mui-input" value="{{ $record?->title ?? $pageMeta['title'] }}">
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="mui-field">
                <label class="mui-label" for="subpageUrl">URL pública</label>
                <input type="text" id="subpageUrl" class="mui-input" value="{{ $pageMeta['public_url'] }}" readonly>
              </div>
            </div>
            <div class="col-12">
              <div class="mui-field">
                <label class="mui-label" for="subpageSubtitle">Descripción / Resumen</label>
                <textarea id="subpageSubtitle" class="mui-textarea" rows="2">{{ $record?->subtitle ?? $pageMeta['subtitle'] }}</textarea>
              </div>
            </div>
            <div class="col-12">
              <div class="mui-field">
                <label class="mui-label" for="subpageNotes">Notas internas de administración</label>
                <textarea id="subpageNotes" class="mui-textarea" rows="3" placeholder="Notas o cambios pendientes para esta subpágina...">{{ $record?->content['notes'] ?? '' }}</textarea>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

  </main>

  <div class="mui-snackbar" id="muiSnackbar" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill text-info"></i>
    <span id="muiSnackbarText">Guardado.</span>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script>
    document.getElementById('btnSaveSubpage')?.addEventListener('click', async function () {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const snack = document.getElementById('muiSnackbar');
      const snackText = document.getElementById('muiSnackbarText');

      try {
        const res = await fetch('{{ route('admin.pages.update', $slug) }}', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
          },
          body: JSON.stringify({
            title: document.getElementById('subpageTitle').value,
            subtitle: document.getElementById('subpageSubtitle').value,
            is_visible: document.getElementById('subpageVisible').checked,
            notes: document.getElementById('subpageNotes').value
          })
        });
        const data = await res.json();
        snackText.textContent = res.ok ? (data.message || 'Guardado correctamente.') : (data.message || 'Error al guardar.');
      } catch (e) {
        snackText.textContent = 'Error de conexión.';
      }
      snack.classList.add('show');
      setTimeout(() => snack.classList.remove('show'), 3000);
    });
  </script>
</body>
</html>
