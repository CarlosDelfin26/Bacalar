<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cenote;
use App\Models\HomeSection;
use App\Models\Monument;
use App\Models\NavigationLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeEditorController extends Controller
{
    /**
     * Muestra el editor modular de la página principal conectado a PostgreSQL.
     */
    public function edit()
    {
        $dbConnected = false;
        $sections = collect();
        $navLinks = collect();
        $cenotes = collect();
        $monuments = collect();

        try {
            DB::connection()->getPdo();
            if (Schema::hasTable('home_sections')) {
                $dbConnected = true;
                $sections = HomeSection::orderBy('sort_order')->get()->keyBy('slug');
                $navLinks = Schema::hasTable('navigation_links')
                    ? NavigationLink::orderBy('sort_order')->get()
                    : collect();
                $cenotes = Schema::hasTable('cenotes')
                    ? Cenote::orderBy('sort_order')->get()
                    : collect();
                $monuments = Schema::hasTable('monuments')
                    ? Monument::orderBy('sort_order')->get()
                    : collect();
            }
        } catch (\Throwable $e) {
            // Si PostgreSQL aún no está configurado o migrado, la vista usa los valores base
            $dbConnected = false;
        }

        return view('admin.home-editor', compact(
            'dbConnected',
            'sections',
            'navLinks',
            'cenotes',
            'monuments'
        ));
    }

    /**
     * Actualiza una sección modular de la página principal en PostgreSQL.
     */
    public function updateSection(Request $request, string $slug)
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string'],
            'is_visible' => ['nullable', 'boolean'],
            'content' => ['nullable', 'array'],
        ]);

        $section = HomeSection::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $request->input('name', ucfirst($slug)),
                'eyebrow' => $validated['eyebrow'] ?? null,
                'title' => $validated['title'] ?? null,
                'subtitle' => $validated['subtitle'] ?? null,
                'is_visible' => $request->boolean('is_visible', true),
                'content' => $validated['content'] ?? [],
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Sección "' . $section->name . '" guardada en PostgreSQL.',
            'section' => $section,
        ]);
    }
}

