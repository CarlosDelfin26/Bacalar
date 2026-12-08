
/**
 * ==========================================================
 * BACALAR TOURISM — GASTRONOMIA.JS
 * Interactividad exclusiva del módulo de Gastronomía
 * ==========================================================
 */

// Ruta de imágenes proporcionada por Laravel.
const gastronomiaImageBase = document.currentScript?.dataset.imageBase;

// Registro de imágenes para evitar cargas duplicadas.
const imageCache = new Map();

// Inicialización del módulo.
document.addEventListener('DOMContentLoaded', () => {

    initGastronomiaFilters();
    initGastronomiaImages();
    initGastronomiaModals();

    console.log('[Bacalar Tourism] Gastronomía inicializada.');

});

/**
 * ==========================================================
 * 1. FILTROS GASTRONÓMICOS
 * ==========================================================
 */

function initGastronomiaFilters() {

    const buttons = document.querySelectorAll('.filtro-btn');

    const cards = document.querySelectorAll(
        '#restaurantes-grid [data-category]'
    );

    if (!buttons.length || !cards.length) return;

    buttons.forEach((button) => {

        button.addEventListener('click', () => {

            const filter = button.dataset.filter;

            // Actualizar el estado de los botones.
            buttons.forEach((item) => {

                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');

            });

            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');

            // Mostrar las tarjetas correspondientes.
            cards.forEach((card) => {

                const matches =
                    filter === 'todos' ||
                    card.dataset.category === filter;

                card.hidden = !matches;

            });

        });

    });

}

/**
 * ==========================================================
 * 2. CARGA DIFERIDA DE IMÁGENES (LAZY LOADING)
 * ==========================================================
 */

function initGastronomiaImages() {

    if (!gastronomiaImageBase) return;

    const placeholders = document.querySelectorAll(
        '.gastronomia-placeholder[data-image]'
    );

    // Excluir las imágenes de los modales.
    const visibleImages = Array.from(placeholders).filter(
        (placeholder) => !placeholder.closest('.modal')
    );

    // Compatibilidad con navegadores antiguos.
    if (!('IntersectionObserver' in window)) {

        visibleImages.forEach(loadGastronomiaImage);

        return;

    }

    // Observar las imágenes próximas a la pantalla.
    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (!entry.isIntersecting) return;

            loadGastronomiaImage(entry.target);

            // Dejar de observar la imagen solicitada.
            observer.unobserve(entry.target);

        });

    }, {

        root: null,
        rootMargin: '200px 0px',
        threshold: 0.01

    });

    visibleImages.forEach((placeholder) => {

        observer.observe(placeholder);

    });

}

/**
 * ==========================================================
 * 3. CARGA Y REUTILIZACIÓN DE IMÁGENES
 * ==========================================================
 */

function loadGastronomiaImage(placeholder) {

    if (!gastronomiaImageBase) return;

    // Evitar cargar nuevamente una imagen aplicada.
    if (placeholder.classList.contains('has-image')) return;

    const filename = placeholder.dataset.image;

    if (!filename) return;

    const base = gastronomiaImageBase.replace(/\/+$/, '');
    let imageUrl = '';
    if (/^(https?:\/\/|\/|data:)/i.test(filename)) {
        imageUrl = filename;
    } else if (filename.includes('/')) {
        const originBase = base.replace(/\/img\/gastronomia$/i, '');
        imageUrl = `${originBase}/${filename.replace(/^\/+/, '')}`;
    } else {
        imageUrl = `${base}/${filename}`;
    }

    // Crear una única solicitud por fotografía.
    if (!imageCache.has(imageUrl)) {

        const request = new Promise((resolve, reject) => {

            const image = new Image();

            image.decoding = 'async';

            image.onload = () => resolve(imageUrl);

            image.onerror = () => reject(
                new Error(`No se pudo cargar: ${filename}`)
            );

            image.src = imageUrl;

        });

        imageCache.set(imageUrl, request);

    }

    // Reutilizar la solicitud existente.
    imageCache.get(imageUrl)

        .then((url) => {

            placeholder.style.backgroundImage = `url("${url}")`;

            placeholder.classList.add('has-image');

        })

        .catch(() => {

            // Conservar el espacio reservado si ocurre un error.
            placeholder.classList.remove('has-image');

            imageCache.delete(imageUrl);

            console.warn(
                `[Gastronomía] Imagen no disponible: ${filename}`
            );

        });

}

/**
 * ==========================================================
 * 4. OPTIMIZACIÓN DE MODALES
 * ==========================================================
 */

function initGastronomiaModals() {

    const modals = document.querySelectorAll('.site-modal');

    modals.forEach((modal) => {

        // Cargar las imágenes únicamente al abrir el modal.
        modal.addEventListener('show.bs.modal', () => {

            const images = modal.querySelectorAll(
                '.gastronomia-placeholder[data-image]'
            );

            images.forEach(loadGastronomiaImage);

        });

    });

}
