<?php

use App\Http\Controllers\Admin\HomeEditorController;
use App\Http\Controllers\Admin\SubpageController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Middleware\AdminAuthMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

// Página principal (renderiza resources/views/index.blade.php)
Route::view('/', 'index')->name('home');

// Redirección para compatibilidad con accesos a /index.html
Route::redirect('/index.html', '/');

// Autenticación para el panel de administración (Protegido por contraseña provisional)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::match(['get', 'post'], '/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Panel de administración protegido (requiere autenticación)
Route::middleware(['admin.auth'])->group(function () {
    Route::view('/admin', 'admin.index')->name('admin.index');
    Route::view('/admin/dashboard', 'admin.index')->name('admin.dashboard');

    Route::prefix('/admin/pagina-principal')->name('admin.home.')->group(function () {
        Route::get('/', [HomeEditorController::class, 'edit'])->name('edit');
        Route::put('/secciones/{slug}', [HomeEditorController::class, 'updateSection'])->name('section.update');
        Route::patch('/secciones/{slug}/visibilidad', [HomeEditorController::class, 'toggleSectionVisibility'])->name('section.visibility');

        Route::post('/enlaces', [HomeEditorController::class, 'storeLink'])->name('links.store');
        Route::put('/enlaces/{link}', [HomeEditorController::class, 'updateLink'])->name('links.update');
        Route::delete('/enlaces/{link}', [HomeEditorController::class, 'destroyLink'])->name('links.destroy');

        Route::post('/cenotes', [HomeEditorController::class, 'storeCenote'])->name('cenotes.store');
        Route::put('/cenotes/{cenote}', [HomeEditorController::class, 'updateCenote'])->name('cenotes.update');
        Route::delete('/cenotes/{cenote}', [HomeEditorController::class, 'destroyCenote'])->name('cenotes.destroy');

        Route::post('/monumentos', [HomeEditorController::class, 'storeMonument'])->name('monuments.store');
        Route::put('/monumentos/{monument}', [HomeEditorController::class, 'updateMonument'])->name('monuments.update');
        Route::delete('/monumentos/{monument}', [HomeEditorController::class, 'destroyMonument'])->name('monuments.destroy');

        Route::post('/galeria', [HomeEditorController::class, 'storeGalleryItem'])->name('gallery.store');
        Route::put('/galeria/{galleryItem}', [HomeEditorController::class, 'updateGalleryItem'])->name('gallery.update');
        Route::delete('/galeria/{galleryItem}', [HomeEditorController::class, 'destroyGalleryItem'])->name('gallery.destroy');

        Route::post('/upload', [HomeEditorController::class, 'uploadImage'])->name('upload');
    });

    Route::prefix('/admin/paginas/{slug}')->name('admin.pages.')->group(function () {
        Route::get('/', [SubpageController::class, 'show'])->name('manage');
        Route::put('/', [SubpageController::class, 'update'])->name('update');

        Route::put('/secciones/{sectionSlug}', [SubpageController::class, 'updateSection'])->name('section.update');
        Route::patch('/secciones/{sectionSlug}/visibilidad', [SubpageController::class, 'toggleSectionVisibility'])->name('section.visibility');

        Route::post('/elementos/{collection}', [SubpageController::class, 'storeItem'])->name('items.store');
        Route::put('/elementos/{item}', [SubpageController::class, 'updateItem'])->name('items.update');
        Route::patch('/elementos/{item}/estado', [SubpageController::class, 'toggleItemActive'])->name('items.toggle');
        Route::patch('/elementos/{item}/orden', [SubpageController::class, 'reorderItem'])->name('items.reorder');
        Route::delete('/elementos/{item}', [SubpageController::class, 'destroyItem'])->name('items.destroy');

        Route::post('/upload', [SubpageController::class, 'uploadImage'])->name('upload');
    });
});

// Rutas dinámicas para páginas del equipo (resources/views/pages/*.blade.php)
Route::redirect('/pages/pages/{page}', '/pages/{page}');

Route::get('/pages/{page}', function (string $page) {
    $slug = str_replace('.html', '', $page);

    if ($slug === 'consejos-recomendaciones') {
        if (view()->exists('pages.consejos-recomendaciones')) {
            return view('pages.consejos-recomendaciones');
        }
        $htmlPath = resource_path('views/pages/consejos_recomendaciones/consejos-recomendaciones.html');
        if (file_exists($htmlPath)) {
            return response()->file($htmlPath, ['Content-Type' => 'text/html; charset=UTF-8']);
        }
    }

    $view = 'pages.' . $slug;
    if (view()->exists($view)) {
        return view($view);
    }

    abort(404);
})->name('pages.show');

// Rutas auxiliares de assets para compatibilidad en el pipeline de tests y subpáginas
Route::get('/css/{file}', function (string $file) {
    $candidates = [
        public_path('css/' . $file),
        public_path('css/css_consejos_recomendaciones/' . $file),
    ];
    foreach ($candidates as $path) {
        if (file_exists($path)) {
            return response()->file($path, ['Content-Type' => 'text/css; charset=UTF-8']);
        }
    }
    abort(404);
})->where('file', '.*');

Route::get('/js/{file}', function (string $file) {
    $path = public_path('js/' . $file);
    if (file_exists($path)) {
        return response()->file($path, ['Content-Type' => 'application/javascript']);
    }
    abort(404);
})->where('file', '.*');

Route::get('/img/{file}', function (string $file) {
    $candidates = [
        public_path('img/' . $file),
        public_path('img/img_consejos_recomendaciones/' . $file),
    ];
    foreach ($candidates as $path) {
        if (file_exists($path)) {
            return response()->file($path);
        }
    }
    abort(404);
})->where('file', '.*');

Route::get('/actividades-recreativas', function () {
    return view('pages.actividades_recreativas.actividades-recreativas');
})->name('actividades.recreativas');