<?php

namespace App\Support;

use App\Models\SubpageItem;
use App\Models\SubpageSection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SubpageRegistry
{
    /**
     * Catálogo completo de las vistas en resources/views/pages con sus secciones
     * modulares editables y colecciones CRUD.
     */
    public static function pages(): array
    {
        return [
            'comunidades' => [
                'title' => 'Comunidades',
                'subtitle' => 'Pueblos, turismo comunitario y experiencias locales.',
                'public_url' => '/pages/comunidades.html',
                'view_file' => 'resources/views/pages/Comunidades/comunidades.blade.php',
                'color' => 'color-emerald',
                'icon' => 'bi-people',
                'sections' => [
                    'hero' => [
                        'name' => 'Hero / Portada',
                        'desc' => 'Título principal e imagen panorámica de la portada.',
                        'icon' => 'bi-image-fill',
                        'color' => 'color-sky',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título principal (H1)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Comunidades'],
                            ['key' => 'hero_alt', 'target' => 'content', 'label' => 'Texto alternativo de imagen (ALT)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Collage de presentación de Bacalar: el Fuerte de San Felipe y la Laguna de los Siete Colores'],
                            ['key' => 'hero_image', 'target' => 'content', 'label' => 'Imagen de portada (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'placeholder' => 'img/comunidades/hero.webp', 'default' => 'img/comunidades/hero.webp'],
                        ],
                    ],
                    'encabezado' => [
                        'name' => 'Tarjetas y Modales de Comunidades',
                        'desc' => 'Título, introducción, etiquetas del modal y CRUD completo de tarjetas de comunidades.',
                        'icon' => 'bi-geo-alt-fill',
                        'color' => 'color-emerald',
                        'collection' => 'comunidades',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Comunidades'],
                            ['key' => 'modal_label_tipo', 'target' => 'content', 'label' => 'Etiqueta en modal: Tipo', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Tipo:'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Descripción introductoria', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Ocho comunidades del municipio de Bacalar, Quintana Roo: pueblos a orillas de la laguna, colonias agrícolas, comunidades mayas y una zona arqueológica entre la selva. Toca una tarjeta para verla en detalle.'],
                            ['key' => 'modal_label_ubicacion', 'target' => 'content', 'label' => 'Etiqueta en modal: Ubicación', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Ubicación:'],
                            ['key' => 'modal_label_recomendado', 'target' => 'content', 'label' => 'Etiqueta en modal: Recomendado para', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Recomendado para:'],
                        ],
                    ],
                ],
                'collections' => [
                    'comunidades' => [
                        'label' => 'Tarjetas y Modales de Comunidades',
                        'singular' => 'Comunidad',
                        'description' => 'Agrega, edita, reordena, oculta o elimina comunidades. Puedes personalizar tanto la tarjeta como el contenido e imagen de su ventana modal.',
                        'display' => 'cards',
                        'modal_preview' => 'comunidades',
                        'fields' => [
                            // Pestaña 1: Tarjeta (Card)
                            ['key' => 'title', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Título de la comunidad', 'hint' => 'Nombre principal que aparece en la tarjeta y en el modal.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Xul-Ha'],
                            ['key' => 'alt', 'target' => 'meta', 'group' => 'Tarjeta (Card)', 'label' => 'Descripción de la foto (ALT)', 'hint' => 'Texto breve para accesibilidad y buscadores.', 'type' => 'text', 'placeholder' => 'Ej. Vista aérea de la laguna en Xul-Ha'],
                            ['key' => 'subtitle', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Resumen de la tarjeta', 'hint' => 'Párrafo corto visible debajo del título en la tarjeta.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Escribe un resumen atractivo de 1 o 2 líneas...'],
                            ['key' => 'image_path', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Imagen de la tarjeta', 'hint' => 'Sube una imagen desde tu equipo o pega una ruta relativa.', 'type' => 'image', 'placeholder' => 'img/comunidades/bacalar.webp'],

                            // Pestaña 2: Ventana Modal
                            ['key' => 'description', 'target' => 'column', 'group' => 'Ventana Modal', 'label' => 'Descripción completa', 'hint' => 'Texto principal que el visitante lee al abrir la ventana modal.', 'type' => 'textarea', 'placeholder' => 'Cuenta la historia, atractivos y lo más destacado de la comunidad...'],
                            ['key' => 'category', 'target' => 'column', 'group' => 'Ventana Modal', 'label' => 'Tipo de comunidad', 'hint' => 'Aparece en la primera fila de datos del modal.', 'type' => 'text', 'placeholder' => 'Ej. Comunidad maya / Pueblo rural'],
                            ['key' => 'ubicacion', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Ubicación', 'hint' => 'Aparece en la segunda fila de datos del modal.', 'type' => 'text', 'placeholder' => 'Ej. Orilla de la Laguna de Bacalar'],
                            ['key' => 'recomendado', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Recomendado para', 'hint' => 'Aparece en la tercera fila de datos del modal.', 'type' => 'text', 'placeholder' => 'Ej. Historia, cultura y laguna'],

                            // Pestaña 3: Opciones extra (opcionales)
                            ['key' => 'modal_titulo', 'target' => 'meta', 'group' => 'Opciones extra', 'label' => 'Título alterno en el modal', 'hint' => 'Déjalo vacío para usar el mismo título de la tarjeta.', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'modal_resumen', 'target' => 'meta', 'group' => 'Opciones extra', 'label' => 'Subtítulo sobre la foto del modal', 'hint' => 'Déjalo vacío para reutilizar el resumen de la tarjeta.', 'type' => 'textarea', 'placeholder' => 'Opcional'],
                            ['key' => 'modal_imagen', 'target' => 'meta', 'group' => 'Opciones extra', 'label' => 'Imagen independiente para el modal', 'hint' => 'Déjalo vacío para mostrar la misma foto de la tarjeta.', 'type' => 'image', 'placeholder' => 'Opcional'],
                            ['key' => 'extra_label', 'target' => 'meta', 'group' => 'Opciones extra', 'label' => 'Dato extra — Etiqueta', 'hint' => 'Agrega una cuarta fila opcional en el modal (ej. Distancia:).', 'type' => 'text', 'placeholder' => 'Ej. Distancia:'],
                            ['key' => 'extra_value', 'target' => 'meta', 'group' => 'Opciones extra', 'label' => 'Dato extra — Valor', 'hint' => 'Valor de la cuarta fila opcional.', 'type' => 'text', 'placeholder' => 'Ej. A 20 min del centro de Bacalar'],
                        ],
                        'defaults' => [
                            [
                                'slug' => 'bacalar',
                                'title' => 'Bacalar',
                                'category' => 'Cabecera municipal · Pueblo Mágico',
                                'subtitle' => 'Ciudad principal y Pueblo Mágico por su Laguna de los Siete Colores.',
                                'description' => 'Es la cabecera del municipio y Pueblo Mágico de Quintana Roo, a orillas de la Laguna de los Siete Colores. Desde aquí parten las rutas hacia el resto de las comunidades, y en la foto se aprecia la costa de la laguna con sus cenotes profundos y tonos turquesa.',
                                'image_path' => 'img/comunidades/bacalar.webp',
                                'meta' => [
                                    'ubicacion' => 'Orilla de la Laguna de Bacalar',
                                    'recomendado' => 'Historia, cultura y laguna',
                                    'alt' => 'Vista aérea de la costa de la laguna con cenotes de color azul profundo y turquesa',
                                ],
                            ],
                            [
                                'slug' => 'maya-balam',
                                'title' => 'Maya Balam',
                                'category' => 'Comunidad maya',
                                'subtitle' => 'Es célebre por sus coloridos tejidos hechos a mano y huipiles tradicionales.',
                                'description' => 'Comunidad de raíces mayas, célebre por sus coloridos tejidos hechos a mano y sus huipiles tradicionales. Su vida gira en torno a las tradiciones, la lengua y el trabajo artesanal de sus familias.',
                                'image_path' => 'img/comunidades/maya-balam.webp',
                                'meta' => [
                                    'ubicacion' => 'Interior del municipio de Bacalar',
                                    'recomendado' => 'Artesanías y tradiciones',
                                    'alt' => 'Pirámide maya entre las casas y palapas de una comunidad, con una laguna al fondo',
                                ],
                            ],
                            [
                                'slug' => 'limones',
                                'title' => 'Limones',
                                'category' => 'Comunidad · Punto de conexión',
                                'subtitle' => 'Punto de conexión e intercambio comercial del norte.',
                                'description' => 'Comunidad ubicada al norte del municipio, sobre la ruta que conecta Bacalar con el centro del estado. Funciona como punto de conexión e intercambio comercial para las comunidades de la zona.',
                                'image_path' => 'img/comunidades/limones.webp',
                                'meta' => [
                                    'ubicacion' => 'Norte del municipio de Bacalar',
                                    'recomendado' => 'Comercio local y paso hacia el norte',
                                    'alt' => 'Vista aérea de casas y muelles a orillas de la laguna, junto a la carretera rodeada de selva',
                                ],
                            ],
                            [
                                'slug' => 'salamanca',
                                'title' => 'Salamanca',
                                'category' => 'Colonia agrícola menonita',
                                'subtitle' => 'Colonia agrícola de familias menonitas, famosa por su gran producción de granos y la venta de quesos artesanales.',
                                'description' => 'Colonia agrícola fundada por familias menonitas. Sus parcelas ordenadas, como las de la foto, producen granos a gran escala, y la comunidad es famosa además por la venta de sus quesos artesanales.',
                                'image_path' => 'img/comunidades/salamanca.webp',
                                'meta' => [
                                    'ubicacion' => 'Interior del municipio de Bacalar',
                                    'recomendado' => 'Productos del campo y quesos artesanales',
                                    'alt' => 'Vista aérea de parcelas agrícolas verdes y galpones en la colonia de Salamanca',
                                ],
                            ],
                            [
                                'slug' => 'los-divorciados',
                                'title' => 'Los Divorciados',
                                'category' => 'Pueblo rural',
                                'subtitle' => 'Pueblo rural del interior de la selva que llama la atención por su nombre debido a una vieja separación ejidal.',
                                'description' => 'Pueblo rural del interior de la selva. Llama la atención por su nombre, que según la historia local viene de una vieja separación ejidal. Es una comunidad tranquila, rodeada de vegetación.',
                                'image_path' => 'img/comunidades/los-divorciados.webp',
                                'meta' => [
                                    'ubicacion' => 'Interior de la selva, municipio de Bacalar',
                                    'recomendado' => 'Vida rural e historia ejidal',
                                    'alt' => 'Vista de la laguna en tonos turquesa enmarcada por la selva verde',
                                ],
                            ],
                            [
                                'slug' => 'reforma',
                                'title' => 'Reforma',
                                'category' => 'Comunidad ejidal',
                                'subtitle' => 'Comunidad del interior grande y poblada, famosa por sus tradicionales ferias ejidales y sus grandes fiestas populares.',
                                'description' => 'Una de las comunidades del interior más grandes y pobladas del municipio. Es famosa por sus tradicionales ferias ejidales y sus grandes fiestas populares, que reúnen a visitantes de toda la región.',
                                'image_path' => 'img/comunidades/reforma.webp',
                                'meta' => [
                                    'ubicacion' => 'Interior del municipio de Bacalar',
                                    'recomendado' => 'Ferias y fiestas populares',
                                    'alt' => 'Vista aérea del pueblo de Bacalar entre la selva, con un cenote turquesa en primer plano y la laguna al fondo',
                                ],
                            ],
                            [
                                'slug' => 'chacchoben',
                                'title' => 'Chacchoben',
                                'category' => 'Zona arqueológica y comunidad',
                                'subtitle' => 'El destino cultural más visitado gracias a sus imponentes pirámides mayas rodeadas de selva alta.',
                                'description' => 'El destino cultural más visitado de la zona gracias a su zona arqueológica: imponentes pirámides mayas de piedra, como las de la foto, levantadas en medio de la selva alta. La comunidad vive junto al sitio.',
                                'image_path' => 'img/comunidades/chacchoben.webp',
                                'meta' => [
                                    'ubicacion' => 'Interior del municipio, zona maya',
                                    'recomendado' => 'Arqueología e historia maya',
                                    'alt' => 'Pirámides mayas de piedra de Chacchoben rodeadas de selva alta',
                                ],
                            ],
                            [
                                'slug' => 'buenavista',
                                'title' => 'Buenavista',
                                'category' => 'Comunidad lagunar',
                                'subtitle' => 'Famosa por sus balnearios rústicos y muelles tranquilos con un acceso privilegiado al norte de la laguna.',
                                'description' => 'Comunidad a orillas de la laguna, famosa por sus balnearios rústicos y sus muelles tranquilos. Tiene un acceso privilegiado al norte de la Laguna de Bacalar, ideal para nadar y descansar.',
                                'image_path' => 'img/comunidades/buenavista.webp',
                                'meta' => [
                                    'ubicacion' => 'Orilla norte de la Laguna de Bacalar',
                                    'recomendado' => 'Balnearios y descanso',
                                    'alt' => 'Vista aérea de un cenote azul profundo en la laguna con dos veleros navegando',
                                ],
                            ],
                        ],
                    ],
                ],
            ],

            'consejos-recomendaciones' => [
                'title' => 'Consejos y Recomendaciones',
                'subtitle' => 'Guía de viaje, emergencias y código de conducta.',
                'public_url' => '/pages/consejos-recomendaciones.html',
                'view_file' => 'resources/views/pages/consejos-recomendaciones.blade.php',
                'color' => 'color-sky',
                'icon' => 'bi-envelope',
                'sections' => [
                    'hero' => [
                        'name' => 'Hero / Portada',
                        'desc' => 'Título principal, subtítulo opcional y fotografía panorámica de la guía.',
                        'icon' => 'bi-image-fill',
                        'color' => 'color-sky',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título principal (H1)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Consejos y Recomendaciones'],
                            ['key' => 'hero_alt', 'target' => 'content', 'label' => 'Descripción de la foto (ALT)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Vista panorámica de Bacalar para Consejos y Recomendaciones'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo de portada (opcional)', 'type' => 'text', 'col' => 'col-12', 'placeholder' => 'Ej. Todo lo que necesitas saber para disfrutar Bacalar con responsabilidad', 'default' => ''],
                            ['key' => 'bg_image', 'target' => 'content', 'label' => 'Imagen de portada (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'img/img_consejos_recomendaciones/img_consejos/Inicio_1.png'],
                        ],
                    ],
                    'recomendaciones' => [
                        'name' => 'Consejos y Recomendaciones Rápidas',
                        'desc' => 'Tarjetas con ícono, título y consejo clave para preparar el viaje a Bacalar.',
                        'icon' => 'bi-lightbulb-fill',
                        'color' => 'color-amber',
                        'collection' => 'recomendaciones',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Encabezado visible de la sección (opcional)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'placeholder' => 'Déjalo vacío para mostrar solo las tarjetas', 'default' => ''],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo introductorio (opcional)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'placeholder' => 'Ej. Consejos clave antes de visitar la laguna', 'default' => ''],
                        ],
                    ],
                    'emergencias' => [
                        'name' => 'Directorio de Autoridades y Emergencias',
                        'desc' => 'Teléfonos oficiales de auxilio, salud, protección civil y atención turística.',
                        'icon' => 'bi-telephone-fill',
                        'color' => 'color-rose',
                        'collection' => 'emergencias',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título del directorio', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Directorio de Servicios de Emergencia'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Nota informativa debajo del título (opcional)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'placeholder' => 'Ej. Toca cualquier número para llamar directamente desde tu móvil', 'default' => ''],
                        ],
                    ],
                    'conducta' => [
                        'name' => 'Reglamento / Código de Conducta',
                        'desc' => 'Reglas ambientales con pictogramas para proteger estromatolitos, manglares y la laguna.',
                        'icon' => 'bi-shield-check',
                        'color' => 'color-emerald',
                        'collection' => 'conducta',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título del reglamento', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Código de Conducta del Visitante'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Introducción del reglamento (opcional)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'placeholder' => 'Ej. Ayúdanos a preservar la Laguna de los Siete Colores siguiendo estas normas', 'default' => ''],
                        ],
                    ],
                ],
                'collections' => [
                    'recomendaciones' => [
                        'label' => 'Tarjetas de Consejos Rápidos',
                        'singular' => 'Consejo',
                        'description' => 'Agrega, edita, reordena, oculta o elimina las tarjetas de consejos para el viajero.',
                        'display' => 'cards',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Título del consejo', 'hint' => 'Encabezado breve de la tarjeta.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Mejor época para viajar'],
                            ['key' => 'category', 'target' => 'column', 'label' => 'Etiqueta / Categoría (opcional)', 'hint' => 'Ej. Clima, Transporte, Ecología.', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'description', 'target' => 'column', 'label' => 'Texto del consejo', 'hint' => 'Recomendación breve y clara para el visitante.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Escribe el consejo...'],
                            ['key' => 'icon', 'target' => 'meta', 'label' => 'Ícono de la tarjeta', 'hint' => 'Elige un icono de la galeria o copia el codigo desde la libreria.', 'hint_link' => ['label' => 'Ver libreria →', 'url' => 'https://icons.getbootstrap.com/'], 'type' => 'icon', 'placeholder' => 'bi-sun-fill'],
                        ],
                        'defaults' => [
                            ['slug' => 'llegar', 'title' => 'Llegar es muy fácil', 'description' => 'Autobús ADO desde Cancún o vuelo a Chetumal (a 30 min).', 'meta' => ['icon' => 'bi-car-front-fill']],
                            ['slug' => 'clima', 'title' => 'Mejor clima', 'description' => 'Enero a abril (buen tiempo y sin lluvias).', 'meta' => ['icon' => 'bi-sun-fill']],
                            ['slug' => 'lluvias', 'title' => 'Temporada de lluvias', 'description' => 'Mayo a diciembre (prohibido protección solar, repercute en la laguna).', 'meta' => ['icon' => 'bi-cloud-rain-fill']],
                            ['slug' => 'moverse', 'title' => 'Cómo moverse', 'description' => 'Caminar, o renta bici, moto o auto para sitios lejanos.', 'meta' => ['icon' => 'bi-bicycle']],
                            ['slug' => 'turismo-responsable', 'title' => 'Turismo Responsable', 'description' => 'Usar ropa de manga larga con protección UV, no protector solar.', 'meta' => ['icon' => 'bi-heart-fill']],
                            ['slug' => 'alrededores', 'title' => 'Alrededores', 'description' => 'Visitar laguna y cenote Azul, Xul-Ha.', 'meta' => ['icon' => 'bi-geo-alt-fill']],
                        ],
                    ],
                    'emergencias' => [
                        'label' => 'Teléfonos de Autoridades y Emergencias',
                        'singular' => 'Número de Emergencia',
                        'description' => 'Administra los números de autoridades, auxilio médico y atención al turista (con enlace directo de llamada).',
                        'display' => 'rows',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Nombre de la autoridad o servicio', 'hint' => 'Ej. Emergencias (General), Policía Turística, Hospital.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Emergencias (General)'],
                            ['key' => 'subtitle', 'target' => 'column', 'label' => 'Número telefónico visible', 'hint' => 'Cómo lo verá el visitante en pantalla.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. (983) 834 2886'],
                            ['key' => 'category', 'target' => 'column', 'label' => 'Categoría (opcional)', 'hint' => 'Etiqueta rápida para distinguir el tipo de servicio.', 'type' => 'text', 'placeholder' => 'Ej. 24 horas / Salud / Seguridad / Turismo'],
                            ['key' => 'link_url', 'target' => 'column', 'label' => 'Enlace de llamada (tel:)', 'hint' => 'Opcional: si lo dejas vacío se genera automáticamente desde el teléfono.', 'type' => 'text', 'placeholder' => 'Ej. tel:9838342886'],
                            ['key' => 'description', 'target' => 'column', 'label' => 'Horario o nota adicional (opcional)', 'hint' => 'Aparece como detalle pequeño debajo del nombre del servicio.', 'type' => 'textarea', 'placeholder' => 'Ej. Atención las 24 horas en todo el municipio'],
                        ],
                        'defaults' => [
                            ['slug' => 'emergencias-general', 'title' => 'Emergencias (General)', 'subtitle' => '911', 'link_url' => 'tel:911'],
                            ['slug' => 'oficina-turismo', 'title' => 'Oficina de Turismo', 'subtitle' => '(983) 834 2886', 'link_url' => 'tel:9838342886'],
                            ['slug' => 'hospital', 'title' => 'Hospital', 'subtitle' => '(983) 834 2969', 'link_url' => 'tel:9838342969'],
                            ['slug' => 'cruz-roja', 'title' => 'Cruz Roja', 'subtitle' => '(983) 833 0223', 'link_url' => 'tel:9838330223'],
                            ['slug' => 'centro-antiveneno', 'title' => 'Centro Antiveneno', 'subtitle' => '(983) 134 4115', 'link_url' => 'tel:9831344115'],
                            ['slug' => 'angeles-verdes', 'title' => 'Ángeles Verdes (Auxilio Vial)', 'subtitle' => '078', 'link_url' => 'tel:078'],
                            ['slug' => 'bomberos', 'title' => 'Bomberos', 'subtitle' => '068', 'link_url' => 'tel:068'],
                            ['slug' => 'reporte-incendios', 'title' => 'Reporte de Incendios', 'subtitle' => '800 737 0000', 'link_url' => 'tel:8007370000'],
                            ['slug' => 'proteccion-canina', 'title' => 'Protección Canina', 'subtitle' => '(983) 155 7554', 'link_url' => 'tel:9831557554'],
                        ],
                    ],
                    'conducta' => [
                        'label' => 'Reglas del Código de Conducta',
                        'singular' => 'Regla de Conducta',
                        'description' => 'Agrega, edita, sube pictogramas, reordena o elimina normas del reglamento ambiental del visitante.',
                        'display' => 'rows',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Texto de la regla', 'hint' => 'Norma visible dentro de la tarjeta del reglamento (la numeración se ajusta sola).', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Ej. No usar bloqueadores ni bronceadores al entrar a la laguna.'],
                            ['key' => 'category', 'target' => 'column', 'label' => 'Tema / Categoría (opcional)', 'hint' => 'Ej. Laguna, Manglares, Fauna, Estromatolitos.', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'alt', 'target' => 'meta', 'label' => 'Descripción del pictograma (ALT)', 'hint' => 'Texto alternativo accesible para la imagen.', 'type' => 'text', 'placeholder' => 'Ej. Señal de prohibido tirar basura'],
                            ['key' => 'image_path', 'target' => 'column', 'label' => 'Imagen / pictograma de la regla', 'hint' => 'Sube una imagen desde tu computadora o usa una existente.', 'type' => 'image', 'placeholder' => 'img/img_consejos_recomendaciones/img_consejos/conducta-1.webp'],
                        ],
                        'defaults' => [
                            ['slug' => 'regla-1', 'title' => 'No arrojar basura, cenizas o colillas de cigarro.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-1.webp', 'meta' => ['alt' => 'Prohibido arrojar basura']],
                            ['slug' => 'regla-2', 'title' => 'No tocar, cortar o anclarse a los manglares.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-2.webp', 'meta' => ['alt' => 'Prohibido tocar o cortar manglares']],
                            ['slug' => 'regla-3', 'title' => 'Evitar ruidos y música con volumen alto. Respetar el Santuario de Aves.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-3.webp', 'meta' => ['alt' => 'Evitar ruidos y música con volumen alto']],
                            ['slug' => 'regla-4', 'title' => 'No usar la laguna como baño, ir antes o después de nadar.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-4.webp', 'meta' => ['alt' => 'No usar la laguna como baño']],
                            ['slug' => 'regla-5', 'title' => 'No tocar ni sacar el caracol chivita.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-5.webp', 'meta' => ['alt' => 'No tocar ni sacar el caracol chivita']],
                            ['slug' => 'regla-6', 'title' => 'Evitar la exfoliación con arena de la laguna.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-6.webp', 'meta' => ['alt' => 'Evitar la exfoliación con arena de la laguna']],
                            ['slug' => 'regla-7', 'title' => 'Respetar boyas en zonas protegidas. No traspasarlas ni atarse.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-7.webp', 'meta' => ['alt' => 'Respetar boyas en zonas protegidas']],
                            ['slug' => 'regla-8', 'title' => 'No navegar, nadar o caminar entre los carrizos.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-8.webp', 'meta' => ['alt' => 'No navegar, nadar o caminar entre los carrizos']],
                            ['slug' => 'regla-9', 'title' => 'No tocar, subirse o sentarse en los Estromatolitos. Mantener una distancia mínima de 3 metros.', 'image_path' => 'img/img_consejos_recomendaciones/img_consejos/conducta-9.webp', 'meta' => ['alt' => 'Respetar los estromatolitos']],
                        ],
                    ],
                ],
            ],

            'actividades-recreativas' => [
                'title' => 'Actividades Recreativas',
                'subtitle' => 'Deportes acuáticos, kayak, paddleboard y tours en la laguna.',
                'public_url' => '/actividades-recreativas',
                'view_file' => 'resources/views/pages/actividades_recreativas/actividades-recreativas.blade.php',
                'color' => 'color-teal',
                'icon' => 'bi-water',
                'sections' => [
                    'hero' => [
                        'name' => 'Hero / Portada',
                        'desc' => 'Título de portada, subtítulo opcional e imagen principal de actividades recreativas.',
                        'icon' => 'bi-image-fill',
                        'color' => 'color-sky',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título principal (H1)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Actividades Recreativas'],
                            ['key' => 'hero_alt', 'target' => 'content', 'label' => 'Descripción de la foto (ALT)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Actividades recreativas en Bacalar'],
                            ['key' => 'bg_image', 'target' => 'content', 'label' => 'Imagen de portada (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'img/imagens_actividades_recreativas/hero_A-R/hero-actividades-recreativas.webp'],
                        ],
                    ],
                    'actividades' => [
                        'name' => 'Actividades Recreativas (Cards + Modales)',
                        'desc' => 'Encabezado, etiquetas del modal y CRUD completo de actividades recreativas.',
                        'icon' => 'bi-water',
                        'color' => 'color-teal',
                        'collection' => 'actividades',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Descubre Bacalar'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Vive la aventura, descubre la magia y déjate enamorar por las aguas de Bacalar.'],
                            ['key' => 'label_fecha', 'target' => 'content', 'label' => 'Etiqueta en modal: Fecha', 'type' => 'text', 'col' => 'col-12 col-md-3', 'default' => 'Fecha'],
                            ['key' => 'label_lugar', 'target' => 'content', 'label' => 'Etiqueta en modal: Lugar', 'type' => 'text', 'col' => 'col-12 col-md-3', 'default' => 'Lugar'],
                            ['key' => 'label_participantes', 'target' => 'content', 'label' => 'Etiqueta en modal: Participantes', 'type' => 'text', 'col' => 'col-12 col-md-3', 'default' => 'Participantes'],
                            ['key' => 'label_tipo', 'target' => 'content', 'label' => 'Etiqueta en modal: Tipo', 'type' => 'text', 'col' => 'col-12 col-md-3', 'default' => 'Tipo de actividad'],
                        ],
                    ],
                ],
                'collections' => [
                    'actividades' => [
                        'label' => 'Tarjetas y Modales de Actividades Recreativas',
                        'singular' => 'Actividad',
                        'description' => 'Crea, edita, reordena, oculta o elimina actividades recreativas y personaliza tanto su tarjeta como su ventana modal.',
                        'display' => 'cards',
                        'modal_preview' => 'actividad',
                        'fields' => [
                            // Pestaña 1: Tarjeta (Card)
                            ['key' => 'title', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Nombre de la actividad', 'hint' => 'Título principal visible en la tarjeta.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Paseos en lancha'],
                            ['key' => 'subtitle', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Descripción corta en tarjeta', 'hint' => 'Texto breve visible debajo del título de la tarjeta.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Describe brevemente la experiencia...'],
                            ['key' => 'image_path', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Fotografía de la tarjeta', 'hint' => 'Sube una imagen desde tu equipo o usa una ruta existente.', 'type' => 'image', 'placeholder' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-1.webp'],

                            // Pestaña 2: Ventana Modal
                            ['key' => 'modal_titulo', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Título en el modal (opcional)', 'hint' => 'Déjalo vacío para usar el mismo nombre de la tarjeta.', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'tipo_actividad', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Tipo de actividad', 'hint' => 'Ej. Recreativa y turística, Aventura acuática, Ecológica.', 'type' => 'text', 'placeholder' => 'Recreativa y turística'],
                            ['key' => 'description', 'target' => 'column', 'group' => 'Ventana Modal', 'label' => 'Descripción detallada del modal', 'hint' => 'Párrafo principal que el visitante lee al abrir el modal.', 'type' => 'textarea', 'placeholder' => 'Cuenta en qué consiste el recorrido o actividad...'],
                            ['key' => 'fecha', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Fecha / Temporada', 'hint' => 'Ej. Todo el año / Noviembre a Abril.', 'type' => 'text', 'placeholder' => 'Todo el año'],
                            ['key' => 'lugar', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Lugar / Punto de salida', 'hint' => 'Ej. Laguna de Bacalar, Balneario Municipal.', 'type' => 'text', 'placeholder' => 'Laguna de Bacalar'],
                            ['key' => 'participantes', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Participantes', 'hint' => 'Ej. Familias y grupos, Jóvenes y adultos.', 'type' => 'text', 'placeholder' => 'Familias y grupos'],
                            ['key' => 'modal_imagen', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Imagen de fondo personalizada del modal (opcional)', 'hint' => 'Sube una foto para el fondo del modal o déjalo vacío para usar el fondo por defecto.', 'type' => 'image', 'placeholder' => 'Opcional'],
                        ],
                        'defaults' => [
                            [
                                'slug' => 'paseos-en-lancha',
                                'title' => 'Paseos en lancha',
                                'subtitle' => 'Recorre la Laguna de los Siete Colores y disfruta sus paisajes.',
                                'description' => 'Descubre la belleza de la Laguna de Bacalar mientras recorres sus aguas cristalinas y disfrutas de sus paisajes naturales.',
                                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-1.webp',
                                'meta' => ['fecha' => 'Todo el año', 'lugar' => 'Laguna de Bacalar', 'participantes' => 'Familias y grupos', 'tipo_actividad' => 'Recreativa y turística', 'modal_clase' => 'modal-fondo-1'],
                            ],
                            [
                                'slug' => 'kayak',
                                'title' => 'Kayak',
                                'subtitle' => 'Explora las aguas tranquilas de la laguna mientras haces ejercicio.',
                                'description' => 'Vive una experiencia diferente explorando los rincones más hermosos de la laguna y admirando sus diferentes tonalidades de azul.',
                                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-2.webp',
                                'meta' => ['fecha' => 'Todo el año', 'lugar' => 'Laguna de Bacalar', 'participantes' => 'Familias y grupos', 'tipo_actividad' => 'Recreativa y turística', 'modal_clase' => 'modal-fondo-2'],
                            ],
                            [
                                'slug' => 'paddleboard',
                                'title' => 'Paddleboard',
                                'subtitle' => 'Disfruta de la laguna mientras mantienes el equilibrio sobre una tabla.',
                                'description' => 'Conoce los atractivos naturales de Bacalar y disfruta de un recorrido rodeado de tranquilidad y naturaleza.',
                                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-3.webp',
                                'meta' => ['fecha' => 'Todo el año', 'lugar' => 'Laguna de Bacalar', 'participantes' => 'Familias y grupos', 'tipo_actividad' => 'Recreativa y turística', 'modal_clase' => 'modal-fondo-3'],
                            ],
                            [
                                'slug' => 'ciclismo',
                                'title' => 'Ciclismo',
                                'subtitle' => 'Recorre las calles y alrededores de Bacalar en bicicleta.',
                                'description' => 'Disfruta de una aventura por Bacalar y contempla los paisajes que hacen de este Pueblo Mágico un destino único.',
                                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-4.webp',
                                'meta' => ['fecha' => 'Todo el año', 'lugar' => 'Bacalar y alrededores', 'participantes' => 'Familias y grupos', 'tipo_actividad' => 'Recreativa y turística', 'modal_clase' => 'modal-fondo-4'],
                            ],
                            [
                                'slug' => 'paseos-en-velero',
                                'title' => 'Paseos en velero',
                                'subtitle' => 'El Balneario Municipal el Aserradero, en las orillas de la laguna de Bacalar.',
                                'description' => 'Explora la laguna sin motor, conecta con la naturaleza y disfruta de una experiencia turística inolvidable.',
                                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-5.webp',
                                'meta' => ['fecha' => 'Todo el año', 'lugar' => 'Laguna de Bacalar', 'participantes' => 'Familias y grupos', 'tipo_actividad' => 'Recreativa y ecológica', 'modal_clase' => 'modal-fondo-5'],
                            ],
                            [
                                'slug' => 'jet-ski',
                                'title' => 'Jet ski',
                                'subtitle' => 'Disfruta de la adrenalina y la velocidad sobre el agua mientras vives una aventura.',
                                'description' => 'Vive Bacalar desde el agua y descubre la belleza de sus paisajes naturales en un recorrido especial.',
                                'image_path' => 'img/imagens_actividades_recreativas/cart_A-R/Cart-6.webp',
                                'meta' => ['fecha' => 'Todo el año', 'lugar' => 'Zonas autorizadas', 'participantes' => 'Jóvenes y adultos', 'tipo_actividad' => 'Aventura acuática', 'modal_clase' => 'modal-fondo-6'],
                            ],
                        ],
                    ],
                ],
            ],

            'gastronomia' => [
                'title' => 'Gastronomía',
                'subtitle' => 'Cocina tradicional, cafeterías, mariscos y postres locales.',
                'public_url' => '/pages/gastronomia.html',
                'view_file' => 'resources/views/pages/gastronomia.blade.php',
                'color' => 'color-slate',
                'icon' => 'bi-cup-hot',
                'sections' => [
                    'hero' => [
                        'name' => 'Hero / Portada',
                        'desc' => 'Portada principal con kicker, título, subtítulo, botón CTA e imagen de fondo.',
                        'icon' => 'bi-image-fill',
                        'color' => 'color-sky',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Kicker superior', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Descubre los sabores de Bacalar'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título principal (H1)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Gastronomía'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Tradición, cultura y sabor en cada platillo.'],
                            ['key' => 'cta_text', 'target' => 'content', 'label' => 'Texto del botón CTA', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Explorar gastronomía'],
                            ['key' => 'bg_image', 'target' => 'content', 'label' => 'Imagen de portada (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'img/gastronomia/hero-gastronomia.webp'],
                        ],
                    ],
                    'tradicion' => [
                        'name' => 'Introducción / Tradición',
                        'desc' => 'Narrativa de identidad gastronómica, cita destacada y fotografía lateral.',
                        'icon' => 'bi-book-half',
                        'color' => 'color-orange',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Identidad gastronómica'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Los sabores de nuestra tierra'],
                            ['key' => 'paragraph_1', 'target' => 'content', 'label' => 'Párrafo 1', 'type' => 'textarea', 'col' => 'col-12 col-md-6', 'default' => 'La gastronomía de Bacalar reúne tradiciones mayas, ingredientes regionales e influencias del Caribe mexicano.'],
                            ['key' => 'paragraph_2', 'target' => 'content', 'label' => 'Párrafo 2', 'type' => 'textarea', 'col' => 'col-12 col-md-6', 'default' => 'Desde los platillos preparados con achiote hasta los pescados, las tortillas artesanales y los dulces tradicionales, cada sabor forma parte de la riqueza cultural de la región.'],
                            ['key' => 'quote', 'target' => 'content', 'label' => 'Cita destacada', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Un destino que también se descubre a través de sus sabores.'],
                            ['key' => 'image_caption', 'target' => 'content', 'label' => 'Etiqueta de la fotografía', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Cocina regional'],
                            ['key' => 'image', 'target' => 'content', 'label' => 'Fotografía lateral (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'tradicion.webp'],
                        ],
                    ],
                    'platillos' => [
                        'name' => 'Platillos Tradicionales (Cards + Modal)',
                        'desc' => 'Encabezado, etiquetas de modal y CRUD de platillos típicos con ingredientes.',
                        'icon' => 'bi-egg-fried',
                        'color' => 'color-amber',
                        'collection' => 'platillos',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Cocina regional'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Platillos tradicionales'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo descriptivo', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Conoce algunos de los sabores más representativos de la cocina regional.'],
                            ['key' => 'modal_label_desc', 'target' => 'content', 'label' => 'Título en modal: Descripción', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Descripción'],
                            ['key' => 'modal_label_ing', 'target' => 'content', 'label' => 'Título en modal: Ingredientes', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Ingredientes habituales'],
                        ],
                    ],
                    'restaurantes' => [
                        'name' => '¿Dónde Comer? (Filtros + Maps)',
                        'desc' => 'Tarjetas filtrables por categoría con enlace directo a Google Maps.',
                        'icon' => 'bi-shop',
                        'color' => 'color-teal',
                        'collection' => 'restaurantes',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Experiencias culinarias'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => '¿Dónde comer?'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo descriptivo', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Explora diferentes opciones gastronómicas durante tu visita a Bacalar.'],
                        ],
                    ],
                    'bebidas' => [
                        'name' => 'Bebidas y Postres',
                        'desc' => 'Tarjetas de bebidas artesanales, postres y dulces típicos de Bacalar.',
                        'icon' => 'bi-cup-straw',
                        'color' => 'color-purple',
                        'collection' => 'bebidas',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Sabores para compartir'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Bebidas y postres'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo descriptivo', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Complementa tu experiencia con especialidades dulces y bebidas regionales.'],
                        ],
                    ],
                    'recomendaciones' => [
                        'name' => 'Recomendaciones Gastronómicas',
                        'desc' => 'Encabezado, botón CTA y lista editable de consejos de turismo gastronómico.',
                        'icon' => 'bi-check2-square',
                        'color' => 'color-emerald',
                        'collection' => 'recomendaciones',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Turismo responsable'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Disfruta cada sabor'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo descriptivo', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Recomendaciones para disfrutar tu experiencia gastronómica en Bacalar.'],
                            ['key' => 'cta_text', 'target' => 'content', 'label' => 'Texto del botón CTA', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Explorar platillos'],
                            ['key' => 'cta_href', 'target' => 'content', 'label' => 'Destino del botón CTA', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => '#platillos'],
                        ],
                    ],
                ],
                'collections' => [
                    'platillos' => [
                        'label' => 'Tarjetas y Modales de Platillos Tradicionales',
                        'singular' => 'Platillo',
                        'description' => 'Cada platillo muestra su tarjeta en el grid y despliega un modal con fotografía, descripción e ingredientes.',
                        'display' => 'cards',
                        'modal_preview' => 'platillo',
                        'fields' => [
                            // Pestaña 1: Tarjeta (Card)
                            ['key' => 'title', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Nombre del platillo', 'hint' => 'Título principal en la tarjeta y en el modal.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Cochinita pibil'],
                            ['key' => 'category', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Categoría / Kicker', 'hint' => 'Ej. Cocina tradicional, Sabores del Caribe, Antojitos regionales.', 'type' => 'text', 'placeholder' => 'Cocina tradicional'],
                            ['key' => 'subtitle', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Descripción corta en tarjeta', 'hint' => 'Resumen de 1 a 2 líneas visible en la tarjeta.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Describe brevemente el platillo...'],
                            ['key' => 'image_path', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Fotografía del platillo', 'hint' => 'Sube una imagen o escribe un archivo de img/gastronomia/.', 'type' => 'image', 'placeholder' => 'cochinita-pibil.webp'],

                            // Pestaña 2: Ventana Modal
                            ['key' => 'description', 'target' => 'column', 'group' => 'Ventana Modal', 'label' => 'Descripción detallada', 'hint' => 'Historia y preparación que aparece al abrir el modal del platillo.', 'type' => 'textarea', 'placeholder' => 'Detalle completo del platillo...'],
                            ['key' => 'ingredientes', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Ingredientes habituales', 'hint' => 'Lista separada por comas de los ingredientes principales.', 'type' => 'textarea', 'placeholder' => 'Ej. Cerdo, achiote, naranja agria y hojas de plátano.'],
                            ['key' => 'origen', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Nota o recomendación de maridaje (opcional)', 'hint' => 'Si lo llenas, aparece como bloque adicional en el modal.', 'type' => 'text', 'placeholder' => 'Ej. Ideal acompañado con agua de chaya o cebolla morada'],
                            ['key' => 'modal_imagen', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Imagen alterna del modal (opcional)', 'hint' => 'Déjalo vacío para usar la misma foto de la tarjeta.', 'type' => 'image', 'placeholder' => 'Opcional'],
                        ],
                        'defaults' => [
                            ['slug' => 'cochinita', 'title' => 'Cochinita pibil', 'category' => 'Cocina tradicional', 'image_path' => 'cochinita-pibil.webp', 'subtitle' => 'Carne de cerdo marinada con achiote y naranja agria.', 'description' => 'Platillo tradicional de la península de Yucatán, preparado con carne de cerdo marinada y cocinada lentamente.', 'meta' => ['ingredientes' => 'Cerdo, achiote, naranja agria y hojas de plátano.']],
                            ['slug' => 'pescado', 'title' => 'Pescado Tikin Xic', 'category' => 'Sabores del Caribe', 'image_path' => 'pescado-tikin-xic.webp', 'subtitle' => 'Pescado marinado con achiote y especias regionales.', 'description' => 'Preparación tradicional de pescado característica de la cocina de la península de Yucatán.', 'meta' => ['ingredientes' => 'Pescado, achiote, cítricos, cebolla y especias.']],
                            ['slug' => 'panuchos', 'title' => 'Panuchos', 'category' => 'Antojitos regionales', 'image_path' => 'panuchos.webp', 'subtitle' => 'Tortillas rellenas de frijol acompañadas de carne y vegetales.', 'description' => 'Antojito yucateco elaborado con tortillas de maíz rellenas de frijoles y diferentes acompañamientos.', 'meta' => ['ingredientes' => 'Maíz, frijoles, carne, lechuga y cebolla.']],
                            ['slug' => 'salbutes', 'title' => 'Salbutes', 'category' => 'Antojitos regionales', 'image_path' => 'salbutes.webp', 'subtitle' => 'Tortillas suaves y fritas con ingredientes frescos.', 'description' => 'Antojitos elaborados con masa de maíz frita y acompañados de carne, vegetales y salsas.', 'meta' => ['ingredientes' => 'Maíz, pollo o pavo, lechuga, tomate y cebolla.']],
                            ['slug' => 'sopa', 'title' => 'Sopa de lima', 'category' => 'Cocina tradicional', 'image_path' => 'sopa-de-lima.webp', 'subtitle' => 'Caldo aromático con lima y tiras de tortilla.', 'description' => 'Sopa regional reconocida por su sabor cítrico y sus ingredientes tradicionales.', 'meta' => ['ingredientes' => 'Pollo, lima, tortilla, tomate y especias.']],
                            ['slug' => 'tamales', 'title' => 'Tamales', 'category' => 'Tradición regional', 'image_path' => 'tamales.webp', 'subtitle' => 'Masa de maíz con diferentes rellenos tradicionales.', 'description' => 'Preparación de origen mesoamericano que cuenta con numerosas variantes en la región.', 'meta' => ['ingredientes' => 'Masa de maíz, carne, especias y hojas de plátano.']],
                        ],
                    ],
                    'restaurantes' => [
                        'label' => 'Tarjetas "¿Dónde comer?" (con filtro y Google Maps)',
                        'singular' => 'Opción gastronómica',
                        'description' => 'Agrega categorías o lugares recomendados; los botones de filtro se ajustan automáticamente a las categorías activas.',
                        'display' => 'cards',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Título de la tarjeta', 'hint' => 'Nombre visible en la tarjeta oscura con foto de fondo.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Pescados y mariscos'],
                            ['key' => 'category', 'target' => 'column', 'label' => 'Categoría del filtro', 'hint' => 'Determina en qué pestaña de filtro aparece esta tarjeta.', 'type' => 'select', 'options' => ['tradicional' => 'Cocina tradicional', 'mariscos' => 'Mariscos', 'cafeterias' => 'Cafeterías', 'antojitos' => 'Antojitos', 'internacional' => 'Cocina internacional']],
                            ['key' => 'subtitle', 'target' => 'column', 'label' => 'Etiqueta superior (Tag)', 'hint' => 'Texto pequeño destacado encima del título.', 'type' => 'text', 'placeholder' => 'Ej. Sabores locales'],
                            ['key' => 'link_label', 'target' => 'meta', 'label' => 'Texto del enlace (opcional)', 'hint' => 'Déjalo vacío para mostrar "Buscar lugares →".', 'type' => 'text', 'placeholder' => 'Buscar lugares →'],
                            ['key' => 'description', 'target' => 'column', 'label' => 'Descripción breve', 'hint' => 'Texto descriptivo visible sobre la imagen.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Describe qué encontrará el visitante...'],
                            ['key' => 'link_url', 'target' => 'column', 'label' => 'Enlace de ubicación (Google Maps o web)', 'hint' => 'URL externa que se abre en nueva pestaña.', 'type' => 'url', 'placeholder' => 'https://www.google.com/maps/search/...'],
                            ['key' => 'image_path', 'target' => 'column', 'label' => 'Imagen de fondo de la tarjeta', 'hint' => 'Sube una imagen o escribe un archivo de img/gastronomia/.', 'type' => 'image', 'placeholder' => 'cocina-tradicional.webp'],
                        ],
                        'defaults' => [
                            ['slug' => 'cocina-tradicional', 'title' => 'Cocina tradicional', 'category' => 'tradicional', 'subtitle' => 'Sabores locales', 'description' => 'Descubre los antojitos y platillos de la región.', 'image_path' => 'cocina-tradicional.webp', 'link_url' => 'https://www.google.com/maps/search/restaurantes+comida+tradicional+Bacalar/'],
                            ['slug' => 'pescados-mariscos', 'title' => 'Pescados y mariscos', 'category' => 'mariscos', 'subtitle' => 'Sabores del Caribe', 'description' => 'Disfruta preparaciones con ingredientes y sabores costeros.', 'image_path' => 'mariscos.webp', 'link_url' => 'https://www.google.com/maps/search/restaurantes+mariscos+Bacalar/'],
                            ['slug' => 'cafeterias', 'title' => 'Cafeterías', 'category' => 'cafeterias', 'subtitle' => 'Momentos para disfrutar', 'description' => 'Encuentra espacios para disfrutar desayunos, café y postres.', 'image_path' => 'cafeterias.webp', 'link_url' => 'https://www.google.com/maps/search/cafeterias+Bacalar/'],
                        ],
                    ],
                    'bebidas' => [
                        'label' => 'Tarjetas de Bebidas y Postres',
                        'singular' => 'Bebida o Postre',
                        'description' => 'Agrega, edita, reordena o elimina bebidas tradicionales, postres y dulces regionales.',
                        'display' => 'cards',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Nombre de la especialidad', 'hint' => 'Ej. Pozol, Marquesitas, Agua de chaya.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Marquesitas'],
                            ['key' => 'category', 'target' => 'column', 'label' => 'Categoría / Kicker', 'hint' => 'Ej. Bebida tradicional, Postre regional, Dulce tradicional.', 'type' => 'text', 'placeholder' => 'Postre regional'],
                            ['key' => 'description', 'target' => 'column', 'label' => 'Descripción', 'hint' => 'Texto breve que explica sus ingredientes o preparación.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Describe esta bebida o postre...'],
                            ['key' => 'subtitle', 'target' => 'column', 'label' => 'Nota extra (opcional)', 'hint' => 'Ej. "Se sirve frío" o "Disponible por las tardes en el parque".', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'image_path', 'target' => 'column', 'label' => 'Fotografía', 'hint' => 'Sube una imagen o escribe un archivo de img/gastronomia/.', 'type' => 'image', 'placeholder' => 'pozol.webp'],
                        ],
                        'defaults' => [
                            ['slug' => 'pozol', 'title' => 'Pozol', 'category' => 'Bebida tradicional', 'image_path' => 'pozol.webp', 'description' => 'Bebida regional elaborada a base de maíz, con variantes que incluyen cacao.'],
                            ['slug' => 'marquesitas', 'title' => 'Marquesitas', 'category' => 'Postre regional', 'image_path' => 'marquesitas.webp', 'description' => 'Oblea crujiente enrollada con queso de bola u otros rellenos.'],
                            ['slug' => 'cocadas', 'title' => 'Cocadas', 'category' => 'Dulce tradicional', 'image_path' => 'cocadas.webp', 'description' => 'Dulces elaborados principalmente con coco y azúcar.'],
                        ],
                    ],
                    'recomendaciones' => [
                        'label' => 'Lista de Recomendaciones Gastronómicas',
                        'singular' => 'Recomendación',
                        'description' => 'Consejos prácticos para disfrutar la gastronomía de Bacalar con turismo responsable.',
                        'display' => 'rows',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Texto de la recomendación', 'hint' => 'Aparece como un punto en la lista de recomendaciones.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Ej. Apoya a los pequeños negocios y productores locales.'],
                        ],
                        'defaults' => [
                            ['slug' => 'tip-1', 'title' => 'Apoya a los pequeños negocios y productores locales.'],
                            ['slug' => 'tip-2', 'title' => 'Prueba los platillos tradicionales de la región.'],
                            ['slug' => 'tip-3', 'title' => 'Consulta los precios y horarios antes de visitar un establecimiento.'],
                            ['slug' => 'tip-4', 'title' => 'Informa al personal si tienes alguna alergia alimentaria.'],
                            ['slug' => 'tip-5', 'title' => 'Evita desperdiciar alimentos y utilizar plásticos innecesarios.'],
                        ],
                    ],
                ],
            ],

            'compras-souvenirs' => [
                'title' => 'Compras y Souvenirs',
                'subtitle' => 'Artesanías, comercios locales y recuerdos de Bacalar.',
                'public_url' => '/pages/compras-souvenirs.html',
                'view_file' => 'resources/views/pages/compras-souvenirs.blade.php',
                'color' => 'color-rose',
                'icon' => 'bi-bag-check',
                'sections' => [
                    'hero' => [
                        'name' => 'Hero / Portada',
                        'desc' => 'Título principal y fotografía del carrusel de portada.',
                        'icon' => 'bi-image-fill',
                        'color' => 'color-sky',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título principal (H1)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Compras y Souvenirs'],
                            ['key' => 'hero_alt', 'target' => 'content', 'label' => 'Descripción de la foto (ALT)', 'type' => 'text', 'col' => 'col-12 col-md-6', 'default' => 'Artesanías y souvenirs de Bacalar'],
                            ['key' => 'bg_image', 'target' => 'content', 'label' => 'Imagen de portada (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'img/compras_souvenirs/image_4a6cdc1.jpg'],
                        ],
                    ],
                    'catalogo' => [
                        'name' => 'Catálogo de Souvenirs (Cards + Modal)',
                        'desc' => 'Subtítulo del catálogo, etiquetas del modal y CRUD completo de artesanías y souvenirs.',
                        'icon' => 'bi-bag-heart-fill',
                        'color' => 'color-rose',
                        'collection' => 'souvenirs',
                        'fields' => [
                            ['key' => 'title', 'target' => 'field', 'label' => 'Subtítulo del catálogo', 'type' => 'text', 'col' => 'col-12', 'default' => 'Descubre el diseño local y artesanal de Bacalar'],
                            ['key' => 'label_tipo', 'target' => 'content', 'label' => 'Etiqueta en modal: Tipo', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Tipo:'],
                            ['key' => 'label_ubicacion', 'target' => 'content', 'label' => 'Etiqueta en modal: Ubicación', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Ubicación:'],
                            ['key' => 'label_recomendado', 'target' => 'content', 'label' => 'Etiqueta en modal: Recomendado para', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Recomendado para:'],
                        ],
                    ],
                ],
                'collections' => [
                    'souvenirs' => [
                        'label' => 'Tarjetas y Modales de Productos y Artesanías',
                        'singular' => 'Producto / Souvenir',
                        'description' => 'Crea, edita, reordena, oculta o elimina souvenirs del catálogo y personaliza su tarjeta y ventana modal.',
                        'display' => 'cards',
                        'modal_preview' => 'souvenir',
                        'fields' => [
                            // Pestaña 1: Tarjeta (Card)
                            ['key' => 'title', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Nombre del producto', 'hint' => 'Título principal en la tarjeta y en la cápsula del modal.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Hamacas'],
                            ['key' => 'category', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Tipo / Categoría', 'hint' => 'Ej. Hogar y Decoración, Moda y Accesorios, Recuerdos.', 'type' => 'text', 'placeholder' => 'Hogar y Decoración'],
                            ['key' => 'subtitle', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Resumen corto en tarjeta', 'hint' => 'Frase breve que aparece sobre la parte inferior de la tarjeta.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Escribe una frase breve sobre el producto...'],
                            ['key' => 'image_path', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Fotografía del producto', 'hint' => 'Sube una imagen desde tu equipo o escribe una ruta relativa.', 'type' => 'image', 'placeholder' => 'img/compras_souvenirs/imagen1.1.jpg'],

                            // Pestaña 2: Ventana Modal
                            ['key' => 'description', 'target' => 'column', 'group' => 'Ventana Modal', 'label' => 'Descripción completa del modal', 'hint' => 'Texto principal del lado derecho al abrir la ventana modal.', 'type' => 'textarea', 'placeholder' => 'Detalla materiales, elaboración artesanal y características...'],
                            ['key' => 'ubicacion', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Ubicación / Punto de venta', 'hint' => 'Dónde puede conseguirlo el visitante.', 'type' => 'text', 'placeholder' => 'Mercado artesanal de Bacalar'],
                            ['key' => 'recomendado', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Recomendado para', 'hint' => 'Perfil o interés ideal del visitante.', 'type' => 'text', 'placeholder' => 'Artesanías, Historia y Cultura'],
                            ['key' => 'estado', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Etiqueta de disponibilidad', 'hint' => 'Aparece destacada al pie del modal (ej. Disponible).', 'type' => 'text', 'placeholder' => 'Disponible en tiendas locales'],
                            ['key' => 'modal_imagen', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Imagen alterna del modal (opcional)', 'hint' => 'Déjalo vacío para mostrar la misma fotografía de la tarjeta.', 'type' => 'image', 'placeholder' => 'Opcional'],
                        ],
                        'defaults' => [
                            ['slug' => 'imanes', 'title' => 'Imanes', 'category' => 'Hogar y Decoración', 'subtitle' => 'Recuerdos hechos a mano. El pretexto perfecto para explorar el rincón de las artesanías.', 'description' => 'Ideales para decorar tu refrigerador, pizarrón metálico o cualquier superficie magnética, estos imanes cuentan con un acabado resistente y un imán de excelente sujeción que mantiene tus notas y fotografías siempre en su lugar. Piezas 100% artesanales.', 'image_path' => 'img/compras_souvenirs/imagen1.1.jpg', 'meta' => ['ubicacion' => 'Feria Manos Emprendedoras', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                            ['slug' => 'bolsos', 'title' => 'Bolsos', 'category' => 'Moda y Accesorios', 'subtitle' => 'Auténtico, resistente y con historia. Te dará ganas de correr al rincón de las artesanías.', 'description' => 'Lleva tus esenciales con estilo, tradición y autenticidad con nuestro bolso artesanal. Cada pieza es confeccionada y detallada cuidadosamente a mano por artesanos expertos, logrando una combinación perfecta entre diseño funcional, resistencia y un acabado lleno de color e identidad.', 'image_path' => 'img/compras_souvenirs/imagen1.2.jpg', 'meta' => ['ubicacion' => 'Artesanías El Milagro', 'recomendado' => 'Artesanías, tradiciones', 'estado' => 'Disponible']],
                            ['slug' => 'hamacas', 'title' => 'Hamacas', 'category' => 'Hogar y Decoración', 'subtitle' => 'Hilos que cuentan historias. La hamaca que te invita a descubrir el taller de los artesanos.', 'description' => 'Disfruta del máximo descanso con la suavidad y frescura de nuestra hamaca artesanal. Tejida completamente a mano por maestros artesanos utilizando técnicas tradicionales, esta pieza combina resistencia, comodidad y un diseño lleno de color.', 'image_path' => 'img/compras_souvenirs/imagen1.3.jpg', 'meta' => ['ubicacion' => 'Mercado artesanal de Bacalar', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                            ['slug' => 'llaveros', 'title' => 'Llaveros', 'category' => 'Recuerdos', 'subtitle' => 'Un pedacito de historia en tus manos. Te dará ganas de ir corriendo al taller artesanal.', 'description' => 'Lleva un toque de arte y tradición a donde quiera que vayas con nuestros llaveros artesanales. Cada pieza está elaborada cuidadosamente a mano, combinando colores vibrantes, texturas únicas y materiales resistentes.', 'image_path' => 'img/compras_souvenirs/imagen1.4.jpg', 'meta' => ['ubicacion' => 'Feria Manos Emprendedoras', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                            ['slug' => 'tallados', 'title' => 'Tallados', 'category' => 'Hogar y Decoración', 'subtitle' => 'Madera, arte y manos locales. La escultura que te hará querer visitar el taller artesanal hoy mismo.', 'description' => 'Lleva la calidez de la naturaleza y el valor de la tradición a tus espacios con nuestras piezas de tallado en madera. Cada obra es esculpida pacientemente a mano por artesanos expertos, resaltando las vetas naturales.', 'image_path' => 'img/compras_souvenirs/imagen1.5.jpg', 'meta' => ['ubicacion' => 'Mercadito de artesanías', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                            ['slug' => 'sombreros', 'title' => 'Sombreros', 'category' => 'Moda y Accesorios', 'subtitle' => 'Hechos a mano, llenos de historia. Te dará ganas de correr al rincón de las artesanías.', 'description' => 'Protege tu piel del sol con elegancia, frescura y auténtica tradición con nuestro sombrero artesanal. Cada pieza es tejida y hormada pacientemente a mano por maestros artesanos.', 'image_path' => 'img/compras_souvenirs/imagen1.6.jpg', 'meta' => ['ubicacion' => 'Feria Manos Emprendedoras', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                            ['slug' => 'pulsera', 'title' => 'Pulsera', 'category' => 'Moda y Accesorios', 'subtitle' => 'Historias tejidas con tradición. El pretexto perfecto para ir a explorar el mercado de artesanías.', 'description' => 'Hecho a mano, con el corazón de Bacalar. Cada hilo de esta pulsera ha sido tejido pacientemente a mano por artesanos locales, entrelazando tradiciones y la magia de nuestra tierra.', 'image_path' => 'img/compras_souvenirs/imagen1.7.jpg', 'meta' => ['ubicacion' => 'Artesanías El Milagro', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                            ['slug' => 'ropas', 'title' => 'Ropas', 'category' => 'Moda y Accesorios', 'subtitle' => 'Moda con identidad y tradición. El pretexto perfecto para ir a explorar el mercado artesanal.', 'description' => 'Viste con identidad, frescura y tradición con nuestra línea de ropa artesanal. Cada prenda es confeccionada y detallada cuidadosamente a mano por artesanos expertos, fusionando técnicas ancestrales de bordado y tejido.', 'image_path' => 'img/compras_souvenirs/imagen1.8.jpg', 'meta' => ['ubicacion' => 'Mercado artesanal de Bacalar', 'recomendado' => 'Artesanías, Historia y Cultura', 'estado' => 'Disponible']],
                        ],
                    ],
                ],
            ],

            'cultura-tradiciones' => [
                'title' => 'Cultura y Tradiciones',
                'subtitle' => 'Historia maya, festividades y patrimonio cultural.',
                'public_url' => '/pages/cultura-tradiciones.html',
                'view_file' => 'resources/views/pages/cultura-tradiciones.blade.php',
                'color' => 'color-orange',
                'icon' => 'bi-bank',
                'sections' => [
                    'hero' => [
                        'name' => 'Hero / Portada',
                        'desc' => 'Portada principal de Cultura y Tradiciones con imagen de fondo y CTA.',
                        'icon' => 'bi-image-fill',
                        'color' => 'color-sky',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Herencia viva'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título principal (H1)', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Cultura y Tradiciones'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo', 'type' => 'textarea', 'col' => 'col-12 col-md-8', 'default' => 'Raíces mayas, relatos de piratas, festividades populares y expresiones vivas del Pueblo Mágico.'],
                            ['key' => 'cta_text', 'target' => 'content', 'label' => 'Texto del botón CTA', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Explorar cultura'],
                            ['key' => 'bg_image', 'target' => 'content', 'label' => 'Imagen de portada (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'img/culture/culture-history.webp'],
                        ],
                    ],
                    'intro' => [
                        'name' => 'Historia e Identidad',
                        'desc' => 'Texto narrativo sobre el origen de Bakhalal, cita destacada y fotografía lateral.',
                        'icon' => 'bi-book-half',
                        'color' => 'color-orange',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Memoria de Bakhalal'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Siglos de historia frente a la laguna'],
                            ['key' => 'paragraph_1', 'target' => 'content', 'label' => 'Párrafo 1', 'type' => 'textarea', 'col' => 'col-12 col-md-6', 'default' => 'Antes de la llegada europea, Bakhalal ("lugar rodeado de carrizos") fue un importante punto comercial y ceremonial maya conectado con el Caribe.'],
                            ['key' => 'paragraph_2', 'target' => 'content', 'label' => 'Párrafo 2', 'type' => 'textarea', 'col' => 'col-12 col-md-6', 'default' => 'Hoy, sus festividades patronales, la música tradicional, la lengua maya y el trabajo de sus artesanos mantienen viva la identidad bacalarense.'],
                            ['key' => 'quote', 'target' => 'content', 'label' => 'Cita destacada', 'type' => 'text', 'col' => 'col-12', 'default' => 'Cada celebración en Bacalar honra el encuentro entre la selva, la laguna y su gente.'],
                            ['key' => 'image', 'target' => 'content', 'label' => 'Fotografía lateral (subir archivo o ruta)', 'type' => 'image', 'col' => 'col-12', 'default' => 'img/culture/culture-history.webp'],
                        ],
                    ],
                    'festividades' => [
                        'name' => 'Festividades y Celebraciones (Cards + Modal)',
                        'desc' => 'Calendario y tarjetas de fiestas tradicionales de Bacalar con ventana modal.',
                        'icon' => 'bi-calendar-event-fill',
                        'color' => 'color-amber',
                        'collection' => 'festividades',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Calendario festivo'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Festividades y tradiciones'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo descriptivo', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Celebraciones que reúnen música, danza, gastronomía y devoción popular durante todo el año.'],
                        ],
                    ],
                    'patrimonio' => [
                        'name' => 'Patrimonio y Expresiones Culturales',
                        'desc' => 'Tarjetas de sitios históricos, artes populares y manifestaciones del patrimonio local.',
                        'icon' => 'bi-bank2',
                        'color' => 'color-purple',
                        'collection' => 'patrimonio',
                        'fields' => [
                            ['key' => 'eyebrow', 'target' => 'field', 'label' => 'Etiqueta superior (Eyebrow)', 'type' => 'text', 'col' => 'col-12 col-md-4', 'default' => 'Patrimonio cultural'],
                            ['key' => 'title', 'target' => 'field', 'label' => 'Título de la sección', 'type' => 'text', 'col' => 'col-12 col-md-8', 'default' => 'Expresiones que definen a Bacalar'],
                            ['key' => 'subtitle', 'target' => 'field', 'label' => 'Subtítulo descriptivo', 'type' => 'textarea', 'col' => 'col-12', 'default' => 'Descubre el legado arquitectónico, artístico y comunitario que perdura en el destino.'],
                        ],
                    ],
                ],
                'collections' => [
                    'festividades' => [
                        'label' => 'Tarjetas y Modales de Festividades',
                        'singular' => 'Festividad',
                        'description' => 'Crea, edita, reordena o elimina festividades del calendario cultural bacalarense.',
                        'display' => 'cards',
                        'modal_preview' => 'festividad',
                        'fields' => [
                            // Pestaña 1: Tarjeta (Card)
                            ['key' => 'title', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Nombre de la festividad', 'hint' => 'Título principal en la tarjeta y en el modal.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Feria de San Joaquín'],
                            ['key' => 'category', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Fecha / Temporada', 'hint' => 'Ej. Agosto, 31 oct – 2 nov, Febrero – Marzo.', 'type' => 'text', 'placeholder' => 'Agosto'],
                            ['key' => 'subtitle', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Resumen corto en tarjeta', 'hint' => 'Descripción breve visible en la tarjeta.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Describe brevemente la celebración...'],
                            ['key' => 'image_path', 'target' => 'column', 'group' => 'Tarjeta (Card)', 'label' => 'Fotografía de la festividad', 'hint' => 'Sube una imagen o escribe una ruta existente.', 'type' => 'image', 'placeholder' => 'img/culture/fest-san-joaquin.webp'],

                            // Pestaña 2: Ventana Modal
                            ['key' => 'description', 'target' => 'column', 'group' => 'Ventana Modal', 'label' => 'Descripción detallada', 'hint' => 'Historia y significado de la festividad en el modal.', 'type' => 'textarea', 'placeholder' => 'Detalle completo de la tradición...'],
                            ['key' => 'ubicacion', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Sede / Lugar', 'hint' => 'Dónde se lleva a cabo principalmente.', 'type' => 'text', 'placeholder' => 'Centro Histórico de Bacalar'],
                            ['key' => 'actividades', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Actividades destacadas (opcional)', 'hint' => 'Ej. Vaquerías, gremios, muestra gastronómica, música en vivo.', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'modal_imagen', 'target' => 'meta', 'group' => 'Ventana Modal', 'label' => 'Imagen alterna del modal (opcional)', 'hint' => 'Déjalo vacío para usar la misma foto de la tarjeta.', 'type' => 'image', 'placeholder' => 'Opcional'],
                        ],
                        'defaults' => [
                            ['slug' => 'feria-san-joaquin', 'title' => 'Feria de San Joaquín', 'category' => 'Agosto', 'subtitle' => 'Fiesta patronal con gremios, vaquerías, música regional y actividades culturales.', 'description' => 'La celebración más representativa de Bacalar en honor a San Joaquín, patrono de la ciudad, con bailes tradicionales, procesiones y muestra gastronómica.', 'image_path' => 'img/culture/fest-san-joaquin.webp', 'meta' => ['ubicacion' => 'Centro Histórico de Bacalar']],
                            ['slug' => 'hanal-pixan', 'title' => 'Hanal Pixán', 'category' => '31 oct – 2 nov', 'subtitle' => 'Tradición maya de Día de Muertos con altares, velas y mucbipollo.', 'description' => 'El "alimento de las ánimas" reúne a las familias bacalarenses alrededor de altares adornados con flores de cempasúchil, incienso y platillos tradicionales.', 'image_path' => 'img/culture/fest-hanal-pixan.webp', 'meta' => ['ubicacion' => 'Plaza Principal y comunidades']],
                            ['slug' => 'carnaval-bacalar', 'title' => 'Carnaval de Bacalar', 'category' => 'Febrero – Marzo', 'subtitle' => 'Desfiles de comparsas, carros alegóricos y música frente a la laguna.', 'description' => 'Días de alegría colectiva con comparsas juveniles, trajes coloridos y espectáculos musicales en el corazón del Pueblo Mágico.', 'image_path' => 'img/culture/fest-carnaval.webp', 'meta' => ['ubicacion' => 'Costera y Parque Central']],
                        ],
                    ],
                    'patrimonio' => [
                        'label' => 'Tarjetas de Patrimonio y Expresiones Culturales',
                        'singular' => 'Elemento de Patrimonio',
                        'description' => 'Agrega, edita, reordena o elimina sitios históricos, artes populares y oficios tradicionales.',
                        'display' => 'cards',
                        'fields' => [
                            ['key' => 'title', 'target' => 'column', 'label' => 'Título', 'hint' => 'Nombre del sitio, oficio o expresión cultural.', 'type' => 'text', 'required' => true, 'placeholder' => 'Ej. Fuerte de San Felipe'],
                            ['key' => 'category', 'target' => 'column', 'label' => 'Categoría / Kicker', 'hint' => 'Ej. Patrimonio histórico, Arte popular, Oficio tradicional.', 'type' => 'text', 'placeholder' => 'Patrimonio histórico'],
                            ['key' => 'description', 'target' => 'column', 'label' => 'Descripción', 'hint' => 'Texto descriptivo visible en la tarjeta.', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Explica su relevancia cultural...'],
                            ['key' => 'subtitle', 'target' => 'column', 'label' => 'Nota o ubicación breve (opcional)', 'hint' => 'Ej. Ubicado frente al parque central.', 'type' => 'text', 'placeholder' => 'Opcional'],
                            ['key' => 'image_path', 'target' => 'column', 'label' => 'Fotografía', 'hint' => 'Sube una imagen o escribe una ruta existente.', 'type' => 'image', 'placeholder' => 'img/monuments/monument-fuerte.webp'],
                        ],
                        'defaults' => [
                            ['slug' => 'fuerte-san-felipe', 'title' => 'Fuerte de San Felipe', 'category' => 'Patrimonio histórico', 'description' => 'Fortaleza del siglo XVIII que resguarda el museo de la piratería y la historia de la fundación de Bacalar.', 'image_path' => 'img/monuments/monument-fuerte.webp'],
                            ['slug' => 'bordados-mayas', 'title' => 'Textiles y bordados mayas', 'category' => 'Arte popular', 'description' => 'Huipiles y prendas tejidas a mano en comunidades del municipio que preservan símbolos ancestrales.', 'image_path' => 'img/experiences/artesania-fibras.webp'],
                            ['slug' => 'tallado-madera', 'title' => 'Tallado en madera regional', 'category' => 'Oficio tradicional', 'description' => 'Piezas esculpidas artesanalmente con maderas locales inspiradas en la fauna y la historia maya.', 'image_path' => 'img/experiences/artesania-madera.webp'],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function page(string $slug): ?array
    {
        return self::pages()[$slug] ?? null;
    }

    /**
     * Carga las secciones y colecciones de una subpágina desde la BD,
     * aplicando valores por defecto del registro si algún dato aún no existe.
     */
    public static function loadPageData(string $pageSlug, bool $onlyActive = true): array
    {
        $schema = self::page($pageSlug);
        if (! $schema) {
            return ['schema' => null, 'sections' => collect(), 'collections' => [], 'dbConnected' => false];
        }

        $dbConnected = false;
        $dbSections = collect();
        $dbItems = collect();

        try {
            DB::connection()->getPdo();
            if (Schema::hasTable('subpage_sections')) {
                $dbConnected = true;
                $dbSections = SubpageSection::where('page_slug', $pageSlug)
                    ->orderBy('sort_order')
                    ->get()
                    ->keyBy('section_slug');
            }
            if (Schema::hasTable('subpage_items')) {
                $query = SubpageItem::where('page_slug', $pageSlug)
                    ->orderBy('sort_order')
                    ->orderBy('id');
                if ($onlyActive) {
                    $query->where('is_active', true);
                }
                $dbItems = $query->get()->groupBy('collection_key');
            }
        } catch (\Throwable $e) {
            $dbConnected = false;
        }

        // Combinar secciones con valores por defecto del esquema
        $sections = collect();
        foreach ($schema['sections'] as $sectionSlug => $secDef) {
            $row = $dbSections->get($sectionSlug);
            $defaults = self::extractSectionDefaults($secDef);

            $sections->put($sectionSlug, (object) [
                'section_slug' => $sectionSlug,
                'name' => $row?->name ?? $secDef['name'],
                'eyebrow' => $row !== null ? ($row->eyebrow ?? $defaults['eyebrow']) : $defaults['eyebrow'],
                'title' => $row !== null ? ($row->title ?? $defaults['title']) : $defaults['title'],
                'subtitle' => $row !== null ? ($row->subtitle ?? $defaults['subtitle']) : $defaults['subtitle'],
                'content' => array_merge($defaults['content'], $row?->content ?? []),
                'is_visible' => $row !== null ? (bool) $row->is_visible : true,
            ]);
        }

        // Colecciones: si la tabla existe y tiene registros (o estamos en admin), usar BD;
        // si no está conectada o aún no se sembró en vista pública, devolver defaults en memoria.
        $collections = [];
        foreach ($schema['collections'] as $colKey => $colDef) {
            $hasAnyInDb = $dbConnected && Schema::hasTable('subpage_items')
                && SubpageItem::where('page_slug', $pageSlug)->where('collection_key', $colKey)->exists();

            if ($hasAnyInDb || ! $onlyActive) {
                $collections[$colKey] = $dbItems->get($colKey, collect());
            } else {
                $collections[$colKey] = collect($colDef['defaults'] ?? [])->values()->map(function ($item, $idx) use ($pageSlug, $colKey) {
                    return (object) [
                        'id' => null,
                        'page_slug' => $pageSlug,
                        'collection_key' => $colKey,
                        'slug' => $item['slug'] ?? Str::slug($item['title'] ?? 'item-' . $idx),
                        'title' => $item['title'] ?? '',
                        'subtitle' => $item['subtitle'] ?? null,
                        'category' => $item['category'] ?? null,
                        'description' => $item['description'] ?? null,
                        'image_path' => $item['image_path'] ?? null,
                        'link_url' => $item['link_url'] ?? null,
                        'meta' => $item['meta'] ?? [],
                        'is_active' => true,
                        'sort_order' => $idx + 1,
                    ];
                });
            }
        }

        return [
            'schema' => $schema,
            'sections' => $sections,
            'collections' => $collections,
            'dbConnected' => $dbConnected,
        ];
    }

    /**
     * Extrae valores por defecto de campos y content de una definición de sección.
     */
    public static function extractSectionDefaults(array $secDef): array
    {
        $defaults = [
            'eyebrow' => null,
            'title' => null,
            'subtitle' => null,
            'content' => [],
        ];

        foreach ($secDef['fields'] ?? [] as $field) {
            $val = $field['default'] ?? null;
            if (($field['target'] ?? 'field') === 'content') {
                $defaults['content'][$field['key']] = $val;
            } else {
                $defaults[$field['key']] = $val;
            }
        }

        return $defaults;
    }
}
