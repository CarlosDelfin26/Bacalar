<?php

namespace Database\Seeders;

use App\Models\Cenote;
use App\Models\GalleryItem;
use App\Models\HomeSection;
use App\Models\Monument;
use App\Models\NavigationLink;
use Illuminate\Database\Seeder;

class HomeContentSeeder extends Seeder
{
    /**
     * Pobla la base de datos PostgreSQL con el contenido inicial de la página principal.
     */
    public function run(): void
    {
        $sections = [
            [
                'slug' => 'hero',
                'name' => 'Hero / Portada',
                'eyebrow' => null,
                'title' => 'Bacalar — Pueblo Mágico | Laguna de los Siete Colores',
                'subtitle' => null,
                'content' => [
                    'cta_text' => 'Descubrir Bacalar',
                    'cta_href' => '#sec-nav',
                    'bg_image' => 'img/hero/hero-bg.jpg',
                    'bg_video' => 'videos/hero/hero-bg.mp4',
                    'logo_main' => 'img/branding/logo-bacalar-hero.png',
                    'logo_upb' => 'img/branding/logo-upb.png',
                    'logo_pm' => 'img/branding/logo-pueblo-magico.png',
                ],
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'nav',
                'name' => 'Navegación Secundaria',
                'eyebrow' => null,
                'title' => 'Barra de navegación',
                'subtitle' => null,
                'content' => [],
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'galeria',
                'name' => 'Galería Visual',
                'eyebrow' => 'Galería',
                'title' => 'Bacalar en imágenes',
                'subtitle' => 'Postales de la laguna, su arquitectura y la vida cotidiana del Pueblo Mágico.',
                'content' => [],
                'is_visible' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'naturaleza',
                'name' => 'Laguna y Cenotes',
                'eyebrow' => 'Naturaleza',
                'title' => 'La Laguna de los Siete Colores',
                'subtitle' => 'Sus diferentes profundidades, arenas blancas y corrientes subterráneas crean una paleta única de azules y turquesas.',
                'content' => [],
                'is_visible' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'cultura',
                'name' => 'Cultura e Historia',
                'eyebrow' => 'Cultura e historia',
                'title' => 'Memoria viva de Bacalar',
                'subtitle' => 'Desde antiguos asentamientos mayas hasta historias de piratas y tradiciones que perduran en su gente.',
                'content' => [],
                'is_visible' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'experiencias',
                'name' => 'Vive Bacalar',
                'eyebrow' => 'Experiencias',
                'title' => 'Vive Bacalar',
                'subtitle' => null,
                'content' => [
                    'comunidades_href' => '/pages/comunidades',
                    'comunidades_cta' => 'Explorar comunidades',
                ],
                'is_visible' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'compras',
                'name' => 'Banner Compras',
                'eyebrow' => null,
                'title' => 'Compras y Souvenirs',
                'subtitle' => null,
                'content' => ['href' => '#'],
                'is_visible' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'monumentos',
                'name' => 'Monumentos',
                'eyebrow' => 'Patrimonio',
                'title' => 'Monumentos históricos',
                'subtitle' => 'Tres sitios para entender la historia maya y colonial de Bacalar.',
                'content' => [],
                'is_visible' => true,
                'sort_order' => 8,
            ],
            [
                'slug' => 'guia',
                'name' => 'Guía y Mapa',
                'eyebrow' => null,
                'title' => 'Consejos y recomendaciones',
                'subtitle' => 'Ayúdanos a conservar los estromatolitos y la claridad de la laguna usando bloqueador biodegradable.',
                'content' => ['coordinates' => '18.6783° N, 88.3924° W'],
                'is_visible' => true,
                'sort_order' => 9,
            ],
            [
                'slug' => 'footer',
                'name' => 'Footer y Redes',
                'eyebrow' => 'Pueblo Mágico',
                'title' => 'Bacalar',
                'subtitle' => 'Siete colores, una historia viva.',
                'content' => [
                    'cta_text' => 'Tu siguiente historia comienza frente a la laguna.',
                    'year' => '2026',
                    'legal' => 'Bacalar Tourism. Proyecto realizado por estudiantes de la Universidad Politécnica de Bacalar.',
                    'instagram_url' => '#',
                    'x_url' => '#',
                ],
                'is_visible' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($sections as $section) {
            HomeSection::updateOrCreate(['slug' => $section['slug']], $section);
        }

        $links = [
            ['label' => 'Galería', 'href' => '#galeria', 'sort_order' => 1],
            ['label' => 'Naturaleza', 'href' => '#naturaleza', 'sort_order' => 2],
            ['label' => 'Cultura', 'href' => '#cultura', 'sort_order' => 3],
            ['label' => 'Experiencias', 'href' => '#experiencias', 'sort_order' => 4],
            ['label' => 'Comunidades', 'href' => '/pages/comunidades', 'sort_order' => 5],
            ['label' => 'Compras y Souvenirs', 'href' => '#compras', 'sort_order' => 6],
            ['label' => 'Monumentos', 'href' => '#monumentos', 'sort_order' => 7],
            ['label' => 'Guía de viaje', 'href' => '#guia', 'sort_order' => 8],
            ['label' => 'Consejos', 'href' => '#', 'sort_order' => 9],
            ['label' => 'Gastronomía', 'href' => '#', 'sort_order' => 10],
            ['label' => 'Actividades recreativas', 'href' => '#', 'sort_order' => 11],
        ];

        if (NavigationLink::count() === 0) {
            foreach ($links as $link) {
                NavigationLink::create($link + ['is_active' => true]);
            }
        }

        $cenotes = [
            ['name' => 'Cenote Azul', 'slug' => 'cenote-azul', 'sort_order' => 1],
            ['name' => 'Cenote Cocalitos', 'slug' => 'cenote-cocalitos', 'sort_order' => 2],
            ['name' => 'Cenote Esmeralda', 'slug' => 'cenote-esmeralda', 'sort_order' => 3],
        ];

        foreach ($cenotes as $cenote) {
            Cenote::updateOrCreate(['slug' => $cenote['slug']], $cenote + ['is_active' => true]);
        }

        $monuments = [
            [
                'name' => 'Ichkabal',
                'slug' => 'ichkabal',
                'kicker' => 'Zona arqueológica',
                'summary' => 'Ciudad maya de larga ocupación, rodeada de selva y cuerpos de agua.',
                'image_path' => 'img/monuments/monument-ichkabal.webp',
                'modal_id' => 'modalIchkabal',
                'sort_order' => 1,
            ],
            [
                'name' => 'Chacchoben',
                'slug' => 'chacchoben',
                'kicker' => 'Zona arqueológica',
                'summary' => 'Centro ceremonial maya de la región de los lagos de Quintana Roo.',
                'image_path' => 'img/monuments/monument-chacchoben.webp',
                'modal_id' => 'modalChacchoben',
                'sort_order' => 2,
            ],
            [
                'name' => 'Fuerte San Felipe',
                'slug' => 'fuerte-san-felipe',
                'kicker' => 'Monumento histórico',
                'summary' => 'Fortaleza del siglo XVIII que protegió a Bacalar de los ataques piratas.',
                'image_path' => 'img/monuments/monument-fuerte.webp',
                'modal_id' => 'modalFuerte',
                'sort_order' => 3,
            ],
        ];

        foreach ($monuments as $monument) {
            Monument::updateOrCreate(['slug' => $monument['slug']], $monument + ['is_active' => true]);
        }

        $galleryItems = [
            ['title' => 'Laguna aérea', 'image_path' => 'img/gallery/gallery-laguna-aerea.webp', 'caption' => 'Vista panorámica de los siete colores', 'sort_order' => 1],
            ['title' => 'Fuerte de San Felipe', 'image_path' => 'img/gallery/gallery-fuerte.webp', 'caption' => 'Patrimonio histórico frente a la laguna', 'sort_order' => 2],
            ['title' => 'Cenote cristalino', 'image_path' => 'img/gallery/gallery-card-cenote.webp', 'caption' => 'Aguas profundas y tranquilas', 'sort_order' => 3],
            ['title' => 'Pueblo Mágico', 'image_path' => 'img/gallery/gallery-card-pueblo.webp', 'caption' => 'Arquitectura y vida cotidiana', 'sort_order' => 4],
        ];

        if (GalleryItem::count() === 0) {
            foreach ($galleryItems as $item) {
                GalleryItem::create($item + ['is_active' => true]);
            }
        }
    }
}

