<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cenote;
use App\Models\GalleryItem;
use App\Models\HomeSection;
use App\Models\Monument;
use App\Models\NavigationLink;
use App\Services\ImageOptimizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class HomeEditorController extends Controller
{
    /**
     * Muestra el editor modular de la página principal conectado a la base de datos.
     */
    public function edit()
    {
        $dbConnected = false;
        $sections = collect();
        $navLinks = collect();
        $cenotes = collect();
        $monuments = collect();
        $galleryItems = collect();

        try {
            DB::connection()->getPdo();
            if (Schema::hasTable('home_sections')) {
                $dbConnected = true;
                $sections = HomeSection::orderBy('sort_order')->get()->keyBy('slug');
                $navLinks = Schema::hasTable('navigation_links')
                    ? NavigationLink::orderBy('sort_order')->orderBy('id')->get()
                    : collect();
                $cenotes = Schema::hasTable('cenotes')
                    ? Cenote::orderBy('sort_order')->orderBy('id')->get()
                    : collect();
                $monuments = Schema::hasTable('monuments')
                    ? Monument::orderBy('sort_order')->orderBy('id')->get()
                    : collect();
                $galleryItems = Schema::hasTable('gallery_items')
                    ? GalleryItem::orderBy('sort_order')->orderBy('id')->get()
                    : collect();
            }
        } catch (\Throwable $e) {
            // Si la BD aún no está configurada o migrada, la vista usa los valores base
            $dbConnected = false;
        }

        return view('admin.home-editor', compact(
            'dbConnected',
            'sections',
            'navLinks',
            'cenotes',
            'monuments',
            'galleryItems'
        ));
    }

    /**
     * Actualiza o crea una sección modular de la página principal.
     */
    public function updateSection(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'is_visible' => ['nullable', 'boolean'],
            'content' => ['nullable', 'array'],
        ]);

        $existing = HomeSection::where('slug', $slug)->first();
        $mergedContent = array_merge($existing?->content ?? [], $validated['content'] ?? []);

        $section = HomeSection::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $validated['name'] ?? $existing?->name ?? ucfirst($slug),
                'eyebrow' => $validated['eyebrow'] ?? null,
                'title' => $validated['title'] ?? null,
                'subtitle' => $validated['subtitle'] ?? null,
                'is_visible' => $request->has('is_visible')
                    ? $request->boolean('is_visible')
                    : ($existing?->is_visible ?? true),
                'content' => $mergedContent,
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Sección "' . $section->name . '" guardada correctamente.',
            'section' => $section,
        ]);
    }

    /**
     * Cambia rápidamente la visibilidad de una sección modular.
     */
    public function toggleSectionVisibility(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'is_visible' => ['required', 'boolean'],
        ]);

        $section = HomeSection::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => ucfirst($slug),
                'is_visible' => (bool) $validated['is_visible'],
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => $section->is_visible
                ? 'Sección "' . $section->name . '" activada.'
                : 'Sección "' . $section->name . '" ocultada.',
            'section' => $section,
        ]);
    }

    // =========================================================================
    // CRUD: ENLACES DE NAVEGACIÓN SECUNDARIA
    // =========================================================================

    public function storeLink(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'href' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $nextOrder = (int) (NavigationLink::max('sort_order') ?? 0) + 1;

        $link = NavigationLink::create([
            'label' => $validated['label'],
            'href' => $validated['href'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? $nextOrder,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Enlace "' . $link->label . '" creado.',
            'link' => $link,
        ], 201);
    }

    public function updateLink(Request $request, NavigationLink $link): JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'href' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $link->update([
            'label' => $validated['label'],
            'href' => $validated['href'],
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $link->is_active,
            'sort_order' => $validated['sort_order'] ?? $link->sort_order,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Enlace "' . $link->label . '" actualizado.',
            'link' => $link,
        ]);
    }

    public function destroyLink(NavigationLink $link): JsonResponse
    {
        $label = $link->label;
        $link->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Enlace "' . $label . '" eliminado.',
        ]);
    }

    // =========================================================================
    // CRUD: CENOTES (SECCIÓN NATURALEZA)
    // =========================================================================

    public function storeCenote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $cenote = Cenote::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(Cenote::class, $validated['name']),
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) (Cenote::max('sort_order') ?? 0) + 1,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Cenote "' . $cenote->name . '" creado.',
            'cenote' => $cenote,
        ], 201);
    }

    public function updateCenote(Request $request, Cenote $cenote): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $cenote->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? $cenote->image_path,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $cenote->is_active,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Cenote "' . $cenote->name . '" actualizado.',
            'cenote' => $cenote,
        ]);
    }

    public function destroyCenote(Cenote $cenote): JsonResponse
    {
        $name = $cenote->name;
        $cenote->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Cenote "' . $name . '" eliminado.',
        ]);
    }

    // =========================================================================
    // CRUD: MONUMENTOS HISTÓRICOS Y MODALES
    // =========================================================================

    public function storeMonument(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'summary' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'modal_id' => ['nullable', 'string', 'max:80'],
            'modal_content' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $monument = Monument::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(Monument::class, $validated['name']),
            'kicker' => $validated['kicker'] ?? 'Patrimonio',
            'summary' => $validated['summary'] ?? null,
            'image_path' => $validated['image_path'] ?? 'img/monuments/monument-ichkabal.webp',
            'modal_id' => $validated['modal_id'] ?? ('modal' . Str::studly($validated['name'])),
            'modal_content' => $validated['modal_content'] ?? [],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) (Monument::max('sort_order') ?? 0) + 1,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Monumento "' . $monument->name . '" creado.',
            'monument' => $monument,
        ], 201);
    }

    public function updateMonument(Request $request, Monument $monument): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'summary' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'modal_content' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $monument->update([
            'name' => $validated['name'],
            'kicker' => $validated['kicker'] ?? $monument->kicker,
            'summary' => $validated['summary'] ?? $monument->summary,
            'image_path' => $validated['image_path'] ?? $monument->image_path,
            'modal_content' => array_merge($monument->modal_content ?? [], $validated['modal_content'] ?? []),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $monument->is_active,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Monumento "' . $monument->name . '" actualizado.',
            'monument' => $monument,
        ]);
    }

    public function destroyMonument(Monument $monument): JsonResponse
    {
        $name = $monument->name;
        $monument->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Monumento "' . $name . '" eliminado.',
        ]);
    }

    // =========================================================================
    // CRUD: GALERÍA VISUAL
    // =========================================================================

    public function storeGalleryItem(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'image_path' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $item = GalleryItem::create([
            'title' => $validated['title'],
            'image_path' => $validated['image_path'],
            'caption' => $validated['caption'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) (GalleryItem::max('sort_order') ?? 0) + 1,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Imagen "' . $item->title . '" agregada a la galería.',
            'item' => $item,
        ], 201);
    }

    public function updateGalleryItem(Request $request, GalleryItem $galleryItem): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'image_path' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $galleryItem->update([
            'title' => $validated['title'],
            'image_path' => $validated['image_path'],
            'caption' => $validated['caption'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $galleryItem->is_active,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Imagen "' . $galleryItem->title . '" actualizada.',
            'item' => $galleryItem,
        ]);
    }

    public function destroyGalleryItem(GalleryItem $galleryItem): JsonResponse
    {
        $title = $galleryItem->title;
        $galleryItem->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Imagen "' . $title . '" eliminada de la galería.',
        ]);
    }

    /**
     * Sube y convierte a WebP optimizado cualquier imagen para la página principal.
     */
    public function uploadImage(Request $request, ImageOptimizationService $optimizer): JsonResponse
    {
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
                'home',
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
     * Genera un slug único para evitar colisiones al crear registros nuevos.
     */
    private function uniqueSlug(string $modelClass, string $name): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $counter = 1;

        while ($modelClass::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
