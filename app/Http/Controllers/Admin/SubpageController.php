<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SubpageController extends Controller
{
    /**
     * Catálogo de páginas creadas por el equipo y sus rutas públicas/vistas.
     */
    private const PAGES = [
        'comunidades' => [
            'title' => 'Comunidades',
            'subtitle' => 'Pueblos, turismo comunitario y experiencias locales.',
            'public_url' => '/pages/comunidades.html',
            'view_file' => 'resources/views/pages/Comunidades/comunidades.blade.php',
            'color' => 'color-emerald',
            'icon' => 'bi-people',
        ],
        'consejos-recomendaciones' => [
            'title' => 'Consejos y Recomendaciones',
            'subtitle' => 'Guía de viaje, emergencias y código de conducta.',
            'public_url' => '/pages/consejos-recomendaciones.html',
            'view_file' => 'resources/views/pages/consejos_recomendaciones/consejos-recomendaciones.html',
            'color' => 'color-sky',
            'icon' => 'bi-envelope',
        ],
        'actividades-recreativas' => [
            'title' => 'Actividades Recreativas',
            'subtitle' => 'Deportes acuáticos, kayak, paddleboard y tours en la laguna.',
            'public_url' => '/actividades-recreativas',
            'view_file' => 'resources/views/pages/actividades_recreativas/actividades-recreativas.blade.php',
            'color' => 'color-teal',
            'icon' => 'bi-water',
        ],
        'gastronomia' => [
            'title' => 'Gastronomía',
            'subtitle' => 'Cocina tradicional, cafeterías, mariscos y postres locales.',
            'public_url' => '/pages/gastronomia.html',
            'view_file' => 'resources/views/pages/gastronomia.blade.php',
            'color' => 'color-slate',
            'icon' => 'bi-cup-hot',
        ],
        'compras-souvenirs' => [
            'title' => 'Compras y Souvenirs',
            'subtitle' => 'Artesanías, comercios locales y recuerdos de Bacalar.',
            'public_url' => '/pages/compras-souvenirs.html',
            'view_file' => 'resources/views/pages/compras-souvenirs.blade.php',
            'color' => 'color-rose',
            'icon' => 'bi-bag-check',
        ],
        'cultura-tradiciones' => [
            'title' => 'Cultura y Tradiciones',
            'subtitle' => 'Historia maya, festividades y patrimonio cultural.',
            'public_url' => '/pages/cultura-tradiciones.html',
            'view_file' => 'resources/views/pages/cultura-tradiciones.blade.php',
            'color' => 'color-orange',
            'icon' => 'bi-bank',
        ],
    ];

    public function show(string $slug)
    {
        if (! isset(self::PAGES[$slug])) {
            abort(404);
        }

        $pageMeta = self::PAGES[$slug];
        $fullPath = base_path($pageMeta['view_file']);
        $fileReady = file_exists($fullPath) && filesize($fullPath) > 0;
        $record = null;
        $dbConnected = false;

        try {
            DB::connection()->getPdo();
            if (Schema::hasTable('home_sections')) {
                $dbConnected = true;
                $record = HomeSection::where('slug', 'page-' . $slug)->first();
            }
        } catch (\Throwable $e) {
            $dbConnected = false;
        }

        return view('admin.subpage-editor', [
            'slug' => $slug,
            'pageMeta' => $pageMeta,
            'fileReady' => $fileReady,
            'record' => $record,
            'dbConnected' => $dbConnected,
            'allPages' => self::PAGES,
        ]);
    }

    public function update(Request $request, string $slug): JsonResponse
    {
        if (! isset(self::PAGES[$slug])) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'is_visible' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $section = HomeSection::updateOrCreate(
            ['slug' => 'page-' . $slug],
            [
                'name' => self::PAGES[$slug]['title'],
                'title' => $validated['title'],
                'subtitle' => $validated['subtitle'] ?? null,
                'is_visible' => $request->boolean('is_visible', true),
                'content' => ['notes' => $validated['notes'] ?? ''],
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Configuración de "' . self::PAGES[$slug]['title'] . '" guardada.',
            'section' => $section,
        ]);
    }
}
