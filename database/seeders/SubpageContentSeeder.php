<?php

namespace Database\Seeders;

use App\Models\SubpageItem;
use App\Models\SubpageSection;
use App\Support\SubpageRegistry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubpageContentSeeder extends Seeder
{
    /**
     * Pobla las tablas subpage_sections y subpage_items con el contenido base
     * de todas las vistas mapeadas en resources/views/pages/.
     */
    public function run(): void
    {
        foreach (SubpageRegistry::pages() as $pageSlug => $pageDef) {
            $sectionOrder = 1;
            foreach ($pageDef['sections'] as $sectionSlug => $secDef) {
                $defaults = SubpageRegistry::extractSectionDefaults($secDef);

                SubpageSection::firstOrCreate(
                    [
                        'page_slug' => $pageSlug,
                        'section_slug' => $sectionSlug,
                    ],
                    [
                        'name' => $secDef['name'],
                        'eyebrow' => $defaults['eyebrow'],
                        'title' => $defaults['title'],
                        'subtitle' => $defaults['subtitle'],
                        'content' => $defaults['content'],
                        'is_visible' => true,
                        'sort_order' => $sectionOrder,
                    ]
                );
                $sectionOrder++;
            }

            foreach ($pageDef['collections'] as $colKey => $colDef) {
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
    }
}
