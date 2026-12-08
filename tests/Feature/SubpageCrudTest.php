<?php

namespace Tests\Feature;

use App\Models\SubpageItem;
use App\Models\SubpageSection;
use Database\Seeders\SubpageContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubpageCrudTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        'comunidades' => '/pages/comunidades.html',
        'consejos-recomendaciones' => '/pages/consejos-recomendaciones.html',
        'actividades-recreativas' => '/actividades-recreativas',
        'gastronomia' => '/pages/gastronomia.html',
        'compras-souvenirs' => '/pages/compras-souvenirs.html',
        'cultura-tradiciones' => '/pages/cultura-tradiciones.html',
    ];

    public function test_unauthenticated_user_cannot_access_subpage_editors(): void
    {
        foreach (array_keys(self::PAGES) as $slug) {
            $this->get('/admin/paginas/' . $slug)
                ->assertRedirect('/admin/login');
        }
    }

    public function test_authenticated_admin_can_access_all_six_subpage_editors(): void
    {
        $this->seed(SubpageContentSeeder::class);

        foreach (array_keys(self::PAGES) as $slug) {
            $response = $this->withSession(['admin_authenticated' => true])
                ->get('/admin/paginas/' . $slug);

            $response->assertStatus(200);
            $response->assertViewIs('admin.subpage-editor');
        }
    }

    public function test_all_six_public_subpages_render_successfully_with_seeded_data(): void
    {
        $this->seed(SubpageContentSeeder::class);

        foreach (self::PAGES as $slug => $publicUrl) {
            $this->get($publicUrl)->assertStatus(200);
        }
    }

    public function test_admin_can_update_and_toggle_subpage_section_and_reflect_on_public_view(): void
    {
        $this->seed(SubpageContentSeeder::class);

        // Actualizar título del hero en gastronomía
        $this->withSession(['admin_authenticated' => true])
            ->putJson('/admin/paginas/gastronomia/secciones/hero', [
                'eyebrow' => 'Sabor Bacalar 2026',
                'title' => 'Gastronomía Bacalarense Editada',
                'subtitle' => 'Recetas vivas del sur de Quintana Roo',
                'is_visible' => true,
                'content' => ['cta_text' => 'Ver menú local'],
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->get('/pages/gastronomia.html')
            ->assertStatus(200)
            ->assertSee('Gastronomía Bacalarense Editada')
            ->assertSee('Ver menú local');

        // Ocultar la sección de bebidas
        $this->withSession(['admin_authenticated' => true])
            ->patchJson('/admin/paginas/gastronomia/secciones/bebidas/visibilidad', [
                'is_visible' => false,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertFalse(
            SubpageSection::where('page_slug', 'gastronomia')
                ->where('section_slug', 'bebidas')
                ->value('is_visible')
        );

        $this->get('/pages/gastronomia.html')
            ->assertStatus(200)
            ->assertDontSee('id="bebidas"', false);
    }

    public function test_full_crud_lifecycle_for_subpage_items_reflects_on_public_page(): void
    {
        $this->seed(SubpageContentSeeder::class);

        // CREATE: nuevo souvenir en compras-souvenirs
        $createRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/compras-souvenirs/elementos/souvenirs', [
                'title' => 'Bordado de Bacalar',
                'category' => 'Artesanía Textil',
                'subtitle' => 'Bordado hecho a mano por artesanas locales.',
                'description' => 'Descripción detallada del bordado tradicional de Bacalar.',
                'image_path' => 'img/compras_souvenirs/imagen1.1.jpg',
                'meta' => [
                    'ubicacion' => 'Mercado Central',
                    'recomendado' => 'Cultura y souvenirs',
                    'estado' => 'Disponible',
                ],
                'is_active' => true,
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true]);

        $itemId = $createRes->json('item.id');
        $this->assertNotNull($itemId);

        $this->get('/pages/compras-souvenirs.html')
            ->assertStatus(200)
            ->assertSee('Bordado de Bacalar');

        // UPDATE: editar souvenir
        $this->withSession(['admin_authenticated' => true])
            ->putJson("/admin/paginas/compras-souvenirs/elementos/{$itemId}", [
                'title' => 'Bordado Maya Exclusivo',
                'category' => 'Artesanía Premium',
                'subtitle' => 'Edición especial tejida a mano.',
                'description' => 'Pieza única de colección.',
                'is_active' => true,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->get('/pages/compras-souvenirs.html')
            ->assertStatus(200)
            ->assertSee('Bordado Maya Exclusivo');

        // TOGGLE INACTIVE: ocultar souvenir sin borrarlo
        $this->withSession(['admin_authenticated' => true])
            ->patchJson("/admin/paginas/compras-souvenirs/elementos/{$itemId}/estado", [
                'is_active' => false,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->get('/pages/compras-souvenirs.html')
            ->assertStatus(200)
            ->assertDontSee('Bordado Maya Exclusivo');

        // DELETE: eliminar souvenir
        $this->withSession(['admin_authenticated' => true])
            ->deleteJson("/admin/paginas/compras-souvenirs/elementos/{$itemId}")
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertNull(SubpageItem::find($itemId));
    }

    public function test_crud_item_isolation_prevents_editing_item_from_another_page(): void
    {
        $this->seed(SubpageContentSeeder::class);

        $comunidad = SubpageItem::where('page_slug', 'comunidades')->firstOrFail();

        $this->withSession(['admin_authenticated' => true])
            ->deleteJson("/admin/paginas/gastronomia/elementos/{$comunidad->id}")
            ->assertStatus(404);
    }

    public function test_comunidades_full_card_modal_crud_reorder_and_image_upload(): void
    {
        $this->seed(SubpageContentSeeder::class);

        // 1. Crear una 9na comunidad con datos completos de card y modal
        $createRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/comunidades/elementos/comunidades', [
                'title' => 'Xul-Ha',
                'category' => 'Comunidad lagunar',
                'subtitle' => 'Conocida por los Rápidos de Bacalar y sus estromatolitos.',
                'description' => 'Ubicada al sur de la Laguna de Bacalar, famosa por su canal de aguas cristalinas.',
                'image_path' => 'img/comunidades/bacalar.webp',
                'meta' => [
                    'alt' => 'Rápidos de Xul-Ha en Bacalar',
                    'modal_titulo' => 'Comunidad de Xul-Ha',
                    'modal_resumen' => 'Puerta sur de la Laguna de los Siete Colores',
                    'modal_imagen' => 'img/comunidades/buenavista.webp',
                    'ubicacion' => 'Sur de la Laguna de Bacalar',
                    'recomendado' => 'Naturaleza, kayak y estromatolitos',
                    'extra_label' => 'Distancia:',
                    'extra_value' => '15 minutos desde el centro',
                ],
                'is_active' => true,
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true]);

        $newId = $createRes->json('item.id');

        // Verificar que la nueva tarjeta y sus datos de modal aparecen en /pages/comunidades.html
        $this->get('/pages/comunidades.html')
            ->assertStatus(200)
            ->assertSee('Xul-Ha')
            ->assertSee('Comunidad de Xul-Ha')
            ->assertSee('15 minutos desde el centro');

        // 2. Reordenar hacia arriba la nueva comunidad
        $beforeOrder = SubpageItem::findOrFail($newId)->sort_order;
        $this->withSession(['admin_authenticated' => true])
            ->patchJson("/admin/paginas/comunidades/elementos/{$newId}/orden", [
                'direction' => 'up',
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $afterOrder = SubpageItem::findOrFail($newId)->sort_order;
        $this->assertLessThan($beforeOrder, $afterOrder);

        // 3. Subida de imagen real
        $fakeImg = \Illuminate\Http\UploadedFile::fake()->image('xulha-test.png', 200, 150);
        $uploadRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/comunidades/upload', [
                'image' => $fakeImg,
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true]);

        $uploadedPath = $uploadRes->json('path');
        $this->assertStringStartsWith('img/uploads/comunidades/', $uploadedPath);
        $fullUploadedPath = public_path($uploadedPath);
        $this->assertFileExists($fullUploadedPath);

        // Limpiar archivo de prueba generado
        @unlink($fullUploadedPath);
    }

    public function test_consejos_full_crud_for_tips_emergencies_and_conduct_rules(): void
    {
        $this->seed(SubpageContentSeeder::class);

        // 1. Crear un nuevo consejo rápido con ícono y categoría
        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/consejos-recomendaciones/elementos/recomendaciones', [
                'title' => 'Efectivo en mano',
                'category' => 'Pagos',
                'description' => 'Algunos comercios locales solo aceptan efectivo.',
                'meta' => ['icon' => 'bi-cash-coin'],
                'is_active' => true,
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true]);

        // 2. Crear un nuevo número de autoridad / emergencia (sin link_url para verificar autogeneración tel:)
        $emergRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/consejos-recomendaciones/elementos/emergencias', [
                'title' => 'Capitanía de Puerto',
                'subtitle' => '(983) 834 9999',
                'category' => 'Navegación',
                'description' => 'Reporte de embarcaciones y clima en la laguna',
                'is_active' => true,
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true]);

        // 3. Crear una nueva regla del código de conducta
        $ruleRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/consejos-recomendaciones/elementos/conducta', [
                'title' => 'Usar chaleco salvavidas obligatorio al navegar en kayak.',
                'category' => 'Seguridad',
                'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-7.webp',
                'meta' => ['alt' => 'Uso de chaleco salvavidas'],
                'is_active' => true,
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true]);

        // Verificar que los 3 elementos nuevos se reflejan en vivo en la página pública
        $this->get('/pages/consejos-recomendaciones.html')
            ->assertStatus(200)
            ->assertSee('Efectivo en mano')
            ->assertSee('bi-cash-coin')
            ->assertSee('Capitanía de Puerto')
            ->assertSee('tel:9838349999')
            ->assertSee('Reporte de embarcaciones y clima en la laguna')
            ->assertSee('Usar chaleco salvavidas obligatorio al navegar en kayak.');

        // 4. Ocultar sección de emergencias y comprobar que desaparece de la vista pública
        $this->withSession(['admin_authenticated' => true])
            ->patchJson('/admin/paginas/consejos-recomendaciones/secciones/emergencias/visibilidad', [
                'is_visible' => false,
            ])
            ->assertStatus(200);

        $this->get('/pages/consejos-recomendaciones.html')
            ->assertStatus(200)
            ->assertDontSee('Capitanía de Puerto');

        // 5. Eliminar regla de prueba
        $ruleId = $ruleRes->json('item.id');
        $this->withSession(['admin_authenticated' => true])
            ->deleteJson("/admin/paginas/consejos-recomendaciones/elementos/{$ruleId}")
            ->assertStatus(200);

        $this->assertNull(SubpageItem::find($ruleId));
        $this->assertNotNull(SubpageItem::find($emergRes->json('item.id')));
    }

    public function test_footer_is_not_editable_in_any_admin_editor(): void
    {
        $this->seed(SubpageContentSeeder::class);

        foreach (array_keys(self::PAGES) as $slug) {
            $this->withSession(['admin_authenticated' => true])
                ->get('/admin/paginas/' . $slug)
                ->assertStatus(200)
                ->assertDontSee('data-module="footer"', false);

            $this->withSession(['admin_authenticated' => true])
                ->putJson('/admin/paginas/' . $slug . '/secciones/footer', ['title' => 'X'])
                ->assertStatus(404);
        }

        $this->withSession(['admin_authenticated' => true])
            ->get('/admin/pagina-principal')
            ->assertStatus(200)
            ->assertDontSee('data-module="footer"', false);
    }

    public function test_gastronomia_full_crud_across_all_four_collections_and_dynamic_filters(): void
    {
        $this->seed(SubpageContentSeeder::class);

        // 1. Editar sección Tradición
        $this->withSession(['admin_authenticated' => true])
            ->putJson('/admin/paginas/gastronomia/secciones/tradicion', [
                'eyebrow' => 'Herencia culinaria',
                'title' => 'Cocina viva de Bacalar',
                'content' => [
                    'quote' => 'Sabor maya junto a la laguna.',
                    'image_caption' => 'Fogón tradicional',
                ],
                'is_visible' => true,
            ])
            ->assertStatus(200);

        // 2. Crear un nuevo platillo con modal e ingredientes + recomendación
        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/gastronomia/elementos/platillos', [
                'title' => 'Relleno Negro',
                'category' => 'Cocina tradicional',
                'subtitle' => 'Guiso de recado negro con pavo y huevo cocido.',
                'description' => 'Platillo emblemático de la península preparado con chiles tostados.',
                'image_path' => 'cochinita-pibil.webp',
                'meta' => [
                    'ingredientes' => 'Pavo, recado negro, tomate, epazote y huevo.',
                    'origen' => 'Tradicional en festividades y domingos familiares.',
                ],
                'is_active' => true,
            ])
            ->assertStatus(201);

        // 3. Crear nueva opción en ¿Dónde comer? con filtro "antojitos"
        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/gastronomia/elementos/restaurantes', [
                'title' => 'Antojitos nocturnos del parque',
                'category' => 'antojitos',
                'subtitle' => 'Tradición nocturna',
                'description' => 'Puestos locales alrededor del parque central.',
                'image_path' => 'panuchos.webp',
                'link_url' => 'https://www.google.com/maps/search/antojitos+Bacalar/',
                'meta' => ['link_label' => 'Ver en el mapa →'],
                'is_active' => true,
            ])
            ->assertStatus(201);

        // 4. Crear nueva bebida/postre
        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/gastronomia/elementos/bebidas', [
                'title' => 'Agua de chaya con piña',
                'category' => 'Bebida refrescante',
                'subtitle' => 'Servida bien fría con limón',
                'description' => 'Infusión natural de hojas de chaya fresca licuadas con piña.',
                'image_path' => 'pozol.webp',
                'is_active' => true,
            ])
            ->assertStatus(201);

        // 5. Crear nueva recomendación gastronómica
        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/gastronomia/elementos/recomendaciones', [
                'title' => 'Pregunta por la pesca del día en los restaurantes junto a la laguna.',
                'is_active' => true,
            ])
            ->assertStatus(201);

        // Verificar que TODO aparece en vivo en /pages/gastronomia.html (incluyendo el filtro dinámico "Antojitos")
        $this->get('/pages/gastronomia.html')
            ->assertStatus(200)
            ->assertSee('Cocina viva de Bacalar')
            ->assertSee('Sabor maya junto a la laguna.')
            ->assertSee('Relleno Negro')
            ->assertSee('Tradicional en festividades y domingos familiares.')
            ->assertSee('Antojitos nocturnos del parque')
            ->assertSee('data-filter="antojitos"', false)
            ->assertSee('Ver en el mapa →')
            ->assertSee('Agua de chaya con piña')
            ->assertSee('Servida bien fría con limón')
            ->assertSee('Pregunta por la pesca del día en los restaurantes junto a la laguna.');
    }

    public function test_actividades_compras_and_cultura_full_crud_and_live_rendering(): void
    {
        $this->seed(SubpageContentSeeder::class);

        // 1. Actividades Recreativas: crear actividad con título alterno de modal y etiquetas personalizadas
        $this->withSession(['admin_authenticated' => true])
            ->putJson('/admin/paginas/actividades-recreativas/secciones/actividades', [
                'eyebrow' => 'Aventura Bacalar',
                'title' => 'Explora la laguna',
                'content' => ['label_fecha' => 'Temporada'],
                'is_visible' => true,
            ])
            ->assertStatus(200);

        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/actividades-recreativas/elementos/actividades', [
                'title' => 'Snorkel en Cenote',
                'subtitle' => 'Observa peces y aguas cristalinas.',
                'description' => 'Recorrido guiado con equipo completo en zonas seguras.',
                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-1.webp',
                'meta' => [
                    'modal_titulo' => 'Experiencia de Snorkel',
                    'fecha' => 'Todo el año',
                    'lugar' => 'Cenote Negro',
                    'participantes' => 'Desde 8 años',
                    'tipo_actividad' => 'Acuática guiada',
                ],
                'is_active' => true,
            ])
            ->assertStatus(201);

        $this->get('/actividades-recreativas')
            ->assertStatus(200)
            ->assertSee('Snorkel en Cenote')
            ->assertSee('EXPERIENCIA DE SNORKEL')
            ->assertSee('Temporada')
            ->assertSee('Cenote Negro');

        // 2. Compras y Souvenirs: personalizar etiquetas del modal
        $this->withSession(['admin_authenticated' => true])
            ->putJson('/admin/paginas/compras-souvenirs/secciones/catalogo', [
                'title' => 'Artesanías auténticas de Bacalar',
                'content' => ['label_ubicacion' => 'Punto de venta:'],
                'is_visible' => true,
            ])
            ->assertStatus(200);

        $this->get('/pages/compras-souvenirs.html')
            ->assertStatus(200)
            ->assertSee('Artesanías auténticas de Bacalar')
            ->assertSee('Punto de venta:');

        // 3. Cultura y Tradiciones: crear festividad con actividades destacadas y patrimonio con nota
        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/cultura-tradiciones/elementos/festividades', [
                'title' => 'Festival del Fuerte',
                'category' => 'Noviembre',
                'subtitle' => 'Noches de música, teatro e historia junto al Fuerte de San Felipe.',
                'description' => 'Evento anual que celebra la herencia histórica de Bacalar.',
                'image_path' => 'img/culture/fest-san-joaquin.webp',
                'meta' => [
                    'ubicacion' => 'Explanada del Fuerte de San Felipe',
                    'actividades' => 'Obras históricas, danza folclórica y conciertos',
                ],
                'is_active' => true,
            ])
            ->assertStatus(201);

        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/cultura-tradiciones/elementos/patrimonio', [
                'title' => 'Parroquia de San Felipe',
                'category' => 'Arquitectura histórica',
                'subtitle' => 'Ubicada en el corazón del Centro Histórico',
                'description' => 'Templo emblemático frente al parque principal de Bacalar.',
                'image_path' => 'img/monuments/monument-fuerte.webp',
                'is_active' => true,
            ])
            ->assertStatus(201);

        $this->get('/pages/cultura-tradiciones.html')
            ->assertStatus(200)
            ->assertSee('Festival del Fuerte')
            ->assertSee('Obras históricas, danza folclórica y conciertos')
            ->assertSee('Parroquia de San Felipe')
            ->assertSee('Ubicada en el corazón del Centro Histórico');
    }
}
