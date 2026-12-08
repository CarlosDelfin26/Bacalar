<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use App\Models\SubpageItem;
use App\Models\SubpageSection;
use App\Services\ImageOptimizationService;
use App\Support\SubpageRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SubpageController extends Controller
{
    public function show(string $slug)
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta) {
            abort(404);
        }

        $fullPath = base_path($pageMeta['view_file']);
        $fileReady = file_exists($fullPath) && filesize($fullPath) > 0;

        $this->ensurePageSeeded($slug, $pageMeta);

        $data = SubpageRegistry::loadPageData($slug, false);
        $driver = strtolower((string) config('database.default', 'sqlite'));
        $driverLabels = [
            'pgsql' => 'PostgreSQL conectado',
            'sqlite' => 'SQLite conectado',
            'mysql' => 'MySQL conectado',
            'mariadb' => 'MariaDB conectado',
        ];
        $dbDriverLabel = $data['dbConnected']
            ? ($driverLabels[$driver] ?? 'Base de datos conectada')
            : 'Modo lectura (BD pendiente)';

        return view('admin.subpage-editor', [
            'slug' => $slug,
            'pageMeta' => $pageMeta,
            'fileReady' => $fileReady,
            'dbConnected' => $data['dbConnected'],
            'dbDriverLabel' => $dbDriverLabel,
            'sections' => $data['sections'],
            'collections' => $data['collections'],
            'allPages' => SubpageRegistry::pages(),
        ]);
    }

    /**
     * Actualiza una sección modular de una subpágina (textos, campos content y visibilidad).
     */
    public function updateSection(Request $request, string $slug, string $sectionSlug): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || ! isset($pageMeta['sections'][$sectionSlug])) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'is_visible' => ['nullable', 'boolean'],
            'content' => ['nullable', 'array'],
        ]);

        $secDef = $pageMeta['sections'][$sectionSlug];
        $existing = SubpageSection::where('page_slug', $slug)
            ->where('section_slug', $sectionSlug)
            ->first();

        $defaults = SubpageRegistry::extractSectionDefaults($secDef);
        $mergedContent = array_merge(
            $defaults['content'],
            $existing?->content ?? [],
            $validated['content'] ?? []
        );

        $section = SubpageSection::updateOrCreate(
            [
                'page_slug' => $slug,
                'section_slug' => $sectionSlug,
            ],
            [
                'name' => $validated['name'] ?? $existing?->name ?? $secDef['name'],
                'eyebrow' => array_key_exists('eyebrow', $validated) ? $validated['eyebrow'] : ($existing?->eyebrow ?? $defaults['eyebrow']),
                'title' => array_key_exists('title', $validated) ? $validated['title'] : ($existing?->title ?? $defaults['title']),
                'subtitle' => array_key_exists('subtitle', $validated) ? $validated['subtitle'] : ($existing?->subtitle ?? $defaults['subtitle']),
                'is_visible' => $request->has('is_visible')
                    ? $request->boolean('is_visible')
                    : ($existing?->is_visible ?? true),
                'content' => $mergedContent,
                'sort_order' => $existing?->sort_order ?? (array_search($sectionSlug, array_keys($pageMeta['sections']), true) + 1),
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Sección "' . $section->name . '" guardada correctamente.',
            'section' => $section,
        ]);
    }

    /**
     * Cambia rápidamente la visibilidad de una sección modular de subpágina.
     */
    public function toggleSectionVisibility(Request $request, string $slug, string $sectionSlug): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || ! isset($pageMeta['sections'][$sectionSlug])) {
            abort(404);
        }

        $validated = $request->validate([
            'is_visible' => ['required', 'boolean'],
        ]);

        $secDef = $pageMeta['sections'][$sectionSlug];
        $defaults = SubpageRegistry::extractSectionDefaults($secDef);
        $existing = SubpageSection::where('page_slug', $slug)
            ->where('section_slug', $sectionSlug)
            ->first();

        $section = SubpageSection::updateOrCreate(
            [
                'page_slug' => $slug,
                'section_slug' => $sectionSlug,
            ],
            [
                'name' => $existing?->name ?? $secDef['name'],
                'eyebrow' => $existing?->eyebrow ?? $defaults['eyebrow'],
                'title' => $existing?->title ?? $defaults['title'],
                'subtitle' => $existing?->subtitle ?? $defaults['subtitle'],
                'content' => $existing?->content ?? $defaults['content'],
                'is_visible' => (bool) $validated['is_visible'],
                'sort_order' => $existing?->sort_order ?? (array_search($sectionSlug, array_keys($pageMeta['sections']), true) + 1),
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => $section->is_visible
                ? 'Sección "' . $section->name . '" visible en el sitio.'
                : 'Sección "' . $section->name . '" ocultada.',
            'section' => $section,
        ]);
    }

    // =========================================================================
    // CRUD DE ELEMENTOS REPETIBLES DE SUBPÁGINAS
    // =========================================================================

    public function storeItem(Request $request, string $slug, string $collection): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || ! isset($pageMeta['collections'][$collection])) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'meta' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $nextOrder = (int) (SubpageItem::where('page_slug', $slug)
            ->where('collection_key', $collection)
            ->max('sort_order') ?? 0) + 1;

        $item = SubpageItem::create([
            'page_slug' => $slug,
            'collection_key' => $collection,
            'slug' => $this->uniqueItemSlug($slug, $collection, $validated['title']),
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'link_url' => $validated['link_url'] ?? null,
            'meta' => $validated['meta'] ?? [],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? $nextOrder,
        ]);

        $singular = $pageMeta['collections'][$collection]['singular'] ?? 'Elemento';

        return response()->json([
            'ok' => true,
            'message' => $singular . ' "' . $item->title . '" creado correctamente.',
            'item' => $item,
        ], 201);
    }

    public function updateItem(Request $request, string $slug, SubpageItem $item): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || $item->page_slug !== $slug) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'meta' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $item->update([
            'title' => $validated['title'],
            'subtitle' => array_key_exists('subtitle', $validated) ? $validated['subtitle'] : $item->subtitle,
            'category' => array_key_exists('category', $validated) ? $validated['category'] : $item->category,
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $item->description,
            'image_path' => array_key_exists('image_path', $validated) ? $validated['image_path'] : $item->image_path,
            'link_url' => array_key_exists('link_url', $validated) ? $validated['link_url'] : $item->link_url,
            'meta' => array_merge($item->meta ?? [], $validated['meta'] ?? []),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $item->is_active,
            'sort_order' => $validated['sort_order'] ?? $item->sort_order,
        ]);

        $singular = $pageMeta['collections'][$item->collection_key]['singular'] ?? 'Elemento';

        return response()->json([
            'ok' => true,
            'message' => $singular . ' "' . $item->title . '" actualizado.',
            'item' => $item->fresh(),
        ]);
    }

    public function toggleItemActive(Request $request, string $slug, SubpageItem $item): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || $item->page_slug !== $slug) {
            abort(404);
        }

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $item->update([
            'is_active' => (bool) $validated['is_active'],
        ]);

        return response()->json([
            'ok' => true,
            'message' => $item->is_active
                ? '"' . $item->title . '" activado.'
                : '"' . $item->title . '" ocultado.',
            'item' => $item,
        ]);
    }

    public function destroyItem(string $slug, SubpageItem $item): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || $item->page_slug !== $slug) {
            abort(404);
        }

        $title = $item->title;
        $singular = $pageMeta['collections'][$item->collection_key]['singular'] ?? 'Elemento';
        $item->delete();

        return response()->json([
            'ok' => true,
            'message' => $singular . ' "' . $title . '" eliminado.',
        ]);
    }

    /**
     * Reordena un elemento hacia arriba o abajo dentro de su colección.
     */
    public function reorderItem(Request $request, string $slug, SubpageItem $item): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta || $item->page_slug !== $slug) {
            abort(404);
        }

        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $siblings = SubpageItem::where('page_slug', $slug)
            ->where('collection_key', $item->collection_key)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        // Normalizar sort_order secuencial (1..N)
        foreach ($siblings as $idx => $sib) {
            if ($sib->sort_order !== $idx + 1) {
                $sib->update(['sort_order' => $idx + 1]);
            }
        }

        $currentIndex = $siblings->search(fn ($sib) => $sib->id === $item->id);
        $swapIndex = $validated['direction'] === 'up' ? $currentIndex - 1 : $currentIndex + 1;

        if ($currentIndex !== false && isset($siblings[$swapIndex])) {
            $current = $siblings[$currentIndex];
            $neighbor = $siblings[$swapIndex];

            $tmpOrder = $current->sort_order;
            $current->update(['sort_order' => $neighbor->sort_order]);
            $neighbor->update(['sort_order' => $tmpOrder]);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Orden actualizado.',
        ]);
    }

    /**
     * Sube una imagen desde el equipo, la convierte a WebP optimizado y devuelve su ruta y métricas.
     */
    public function uploadImage(Request $request, string $slug, ImageOptimizationService $optimizer): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta) {
            abort(404);
        }

        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif,bmp,avif', 'max:15360'],
            'context' => ['nullable', 'in:hero,card,modal,icon'],
        ], [
            'image.required' => 'Selecciona una imagen para subir.',
            'image.image' => 'El archivo seleccionado debe ser una imagen válida.',
            'image.mimes' => 'Formatos permitidos: JPG, PNG, WEBP, GIF, BMP o AVIF.',
            'image.max' => 'La imagen original no debe superar 15 MB.',
        ]);

        try {
            $result = $optimizer->storeAsOptimizedWebp(
                $request->file('image'),
                $slug,
                $validated['context'] ?? 'card'
            );
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage() ?: 'No se pudo procesar y optimizar la imagen.',
            ], 422);
        }

        return response()->json(['ok' => true] + $result, 201);
    }

    /**
     * Endpoint legado de configuración general (compatibilidad).
     */
    public function update(Request $request, string $slug): JsonResponse
    {
        $pageMeta = SubpageRegistry::page($slug);
        if (! $pageMeta) {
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
                'name' => $pageMeta['title'],
                'title' => $validated['title'],
                'subtitle' => $validated['subtitle'] ?? null,
                'is_visible' => $request->boolean('is_visible', true),
                'content' => ['notes' => $validated['notes'] ?? ''],
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Configuración de "' . $pageMeta['title'] . '" guardada.',
            'section' => $section,
        ]);
    }

    /**
     * Si la subpágina todavía no tiene ningún registro en BD, siembra sus datos iniciales
     * automáticamente la primera vez que se abre en el panel.
     */
    private function ensurePageSeeded(string $pageSlug, array $pageMeta): void
    {
        try {
            DB::connection()->getPdo();
            if (! Schema::hasTable('subpage_sections') || ! Schema::hasTable('subpage_items')) {
                return;
            }

            $hasSections = SubpageSection::where('page_slug', $pageSlug)->exists();
            if (! $hasSections) {
                $order = 1;
                foreach ($pageMeta['sections'] as $sectionSlug => $secDef) {
                    $defaults = SubpageRegistry::extractSectionDefaults($secDef);
                    SubpageSection::firstOrCreate(
                        ['page_slug' => $pageSlug, 'section_slug' => $sectionSlug],
                        [
                            'name' => $secDef['name'],
                            'eyebrow' => $defaults['eyebrow'],
                            'title' => $defaults['title'],
                            'subtitle' => $defaults['subtitle'],
                            'content' => $defaults['content'],
                            'is_visible' => true,
                            'sort_order' => $order,
                        ]
                    );
                    $order++;
                }

                // Solo sembrar ítems iniciales si la página estaba completamente virgen
                foreach ($pageMeta['collections'] as $colKey => $colDef) {
                    if (SubpageItem::where('page_slug', $pageSlug)->where('collection_key', $colKey)->exists()) {
                        continue;
                    }
                    $itemOrder = 1;
                    foreach ($colDef['defaults'] ?? [] as $item) {
                        SubpageItem::create([
                            'page_slug' => $pageSlug,
                            'collection_key' => $colKey,
                            'slug' => $item['slug'] ?? Str::slug($item['title'] ?? 'item-' . $itemOrder),
                            'title' => $item['title'] ?? 'Elemento ' . $itemOrder,
                            'subtitle' => $item['subtitle'] ?? null,
                            'category' => $item['category'] ?? null,
                            'description' => $item['description'] ?? null,
                            'image_path' => $item['image_path'] ?? null,
                            'link_url' => $item['link_url'] ?? null,
                            'meta' => $item['meta'] ?? [],
                            'is_active' => true,
                            'sort_order' => $itemOrder,
                        ]);
                        $itemOrder++;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Silencioso si no hay conexión a BD
        }
    }

    private function uniqueItemSlug(string $pageSlug, string $collectionKey, string $title): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $counter = 1;

        while (
            SubpageItem::where('page_slug', $pageSlug)
                ->where('collection_key', $collectionKey)
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
