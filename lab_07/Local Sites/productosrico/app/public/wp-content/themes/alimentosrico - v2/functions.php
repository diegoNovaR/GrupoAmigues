<?php
/**
 * Rico Alimentos - functions.php
 * Registro de estilos, scripts, menús, widgets y custom post types
 */

defined('ABSPATH') || exit;

// ─────────────────────────────────────────────
// 1. SOPORTE DEL TEMA
// ─────────────────────────────────────────────
function rico_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption']);
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ]);

    register_nav_menus([
        'primary' => __('Menú Principal', 'rico-alimentos'),
        'footer'  => __('Menú Footer',    'rico-alimentos'),
    ]);
}
add_action('after_setup_theme', 'rico_theme_setup');


// ─────────────────────────────────────────────
// 2. ENCOLAR CSS Y JS
// ─────────────────────────────────────────────
function rico_enqueue_assets() {
    $v = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri();

    // ── CSS ──────────────────────────────────
    wp_enqueue_style('rico-base',      $uri . '/assets/css/base.css',        [], $v);
    wp_enqueue_style('rico-layout',    $uri . '/assets/css/layout.css',      ['rico-base'], $v);
    wp_enqueue_style('rico-hero',      $uri . '/assets/css/modules/hero.css',      ['rico-layout'], $v);
    wp_enqueue_style('rico-productos', $uri . '/assets/css/modules/productos.css', ['rico-layout'], $v);
    wp_enqueue_style('rico-marcas',    $uri . '/assets/css/modules/marcas.css',    ['rico-layout'], $v);
    wp_enqueue_style('rico-nosotros',  $uri . '/assets/css/modules/nosotros.css',  ['rico-layout'], $v);
    wp_enqueue_style('rico-tiendas',   $uri . '/assets/css/modules/tiendas.css',   ['rico-layout'], $v);
    wp_enqueue_style('rico-newsletter',$uri . '/assets/css/modules/newsletter.css',['rico-layout'], $v);
    wp_enqueue_style('rico-footer',    $uri . '/assets/css/modules/footer.css',    ['rico-layout'], $v);
    wp_enqueue_style('rico-static-home',$uri . '/assets/css/rico-static.css',       ['rico-footer'], $v);

    // ── JS ───────────────────────────────────
    // Vendor: GSAP para animaciones avanzadas
    wp_enqueue_script('gsap',          'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true);
    wp_enqueue_script('gsap-scroll',   'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', ['gsap'], '3.12.5', true);

    wp_enqueue_script('rico-utils',    $uri . '/assets/js/utils.js',         ['jquery'], $v, true);
    wp_enqueue_script('rico-anim',     $uri . '/assets/js/animations.js',    ['gsap','gsap-scroll'], $v, true);
    wp_enqueue_script('rico-nav',      $uri . '/assets/js/nav.js',           ['rico-utils'], $v, true);
    wp_enqueue_script('rico-hero-js',  $uri . '/assets/js/modules/hero.js',  ['rico-anim'], $v, true);
    wp_enqueue_script('rico-slider',   $uri . '/assets/js/modules/slider.js',['rico-anim'], $v, true);
    wp_enqueue_script('rico-tiendas-js', $uri . '/assets/js/modules/tiendas.js', ['rico-utils'], $v, true);
    wp_enqueue_script('rico-newsletter-js', $uri . '/assets/js/modules/newsletter.js', ['rico-utils'], $v, true);

    // Pasar datos PHP → JS (ajax url, nonce, etc.)
    wp_localize_script('rico-utils', 'ricoData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('rico_nonce'),
        'siteUrl' => get_site_url(),
        'i18n'    => [
            'newsletterOk'  => __('¡Gracias! Te has suscrito correctamente.', 'rico-alimentos'),
            'newsletterErr' => __('Hubo un error. Intenta nuevamente.', 'rico-alimentos'),
        ],
    ]);
}
add_action('wp_enqueue_scripts', 'rico_enqueue_assets');


// ─────────────────────────────────────────────
// 3. CUSTOM POST TYPE: PRODUCTOS
// ─────────────────────────────────────────────
function rico_register_cpt_productos() {
    register_post_type('producto', [
        'labels' => [
            'name'          => __('Productos',       'rico-alimentos'),
            'singular_name' => __('Producto',        'rico-alimentos'),
            'add_new_item'  => __('Agregar Producto', 'rico-alimentos'),
            'edit_item'     => __('Editar Producto',  'rico-alimentos'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => ['title','editor','thumbnail','excerpt','custom-fields'],
        'menu_icon'    => 'dashicons-drumstick',
        'rewrite'      => ['slug' => 'productos'],
    ]);
}
add_action('init', 'rico_register_cpt_productos');


// ─────────────────────────────────────────────
// 4. CUSTOM POST TYPE: MARCAS
// ─────────────────────────────────────────────
function rico_register_cpt_marcas() {
    register_post_type('marca', [
        'labels' => [
            'name'          => __('Marcas',       'rico-alimentos'),
            'singular_name' => __('Marca',        'rico-alimentos'),
            'add_new_item'  => __('Agregar Marca', 'rico-alimentos'),
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'supports'     => ['title','editor','thumbnail'],
        'menu_icon'    => 'dashicons-awards',
        'rewrite'      => ['slug' => 'marcas'],
    ]);
}
add_action('init', 'rico_register_cpt_marcas');


// ─────────────────────────────────────────────
// 5. TAXONOMÍA: CATEGORÍA DE PRODUCTO
// ─────────────────────────────────────────────
function rico_register_taxonomy_categoria() {
    register_taxonomy('categoria_producto', ['producto'], [
        'labels' => [
            'name'          => __('Categorías',        'rico-alimentos'),
            'singular_name' => __('Categoría',         'rico-alimentos'),
            'add_new_item'  => __('Nueva Categoría',   'rico-alimentos'),
        ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'categoria'],
    ]);
}
add_action('init', 'rico_register_taxonomy_categoria');


// ─────────────────────────────────────────────
// 6. AJAX: SUSCRIPCIÓN AL NEWSLETTER
// ─────────────────────────────────────────────
function rico_newsletter_subscribe() {
    check_ajax_referer('rico_nonce', 'nonce');

    $email = sanitize_email($_POST['email'] ?? '');
    if (!is_email($email)) {
        wp_send_json_error(['msg' => __('Email inválido.', 'rico-alimentos')]);
    }

    // Guardar en custom DB option (puedes reemplazar por Mailchimp API, etc.)
    $suscriptores = get_option('rico_newsletter_suscriptores', []);
    if (!in_array($email, $suscriptores)) {
        $suscriptores[] = $email;
        update_option('rico_newsletter_suscriptores', $suscriptores);
    }

    wp_send_json_success(['msg' => __('¡Suscripción exitosa!', 'rico-alimentos')]);
}
add_action('wp_ajax_nopriv_rico_newsletter', 'rico_newsletter_subscribe');
add_action('wp_ajax_rico_newsletter',        'rico_newsletter_subscribe');


// ─────────────────────────────────────────────
// 7. HELPERS REUTILIZABLES
// ─────────────────────────────────────────────

/**
 * Retorna la URL base de imágenes de un módulo.
 * Uso: rico_img('hero') → .../images/hero/
 */
function rico_img(string $modulo = ''): string {
    $base = get_template_directory_uri() . '/images/';
    return $modulo ? trailingslashit($base . $modulo) : $base;
}

/**
 * Renderiza un template-part con datos adicionales.
 * Uso: rico_part('hero/hero-principal', ['titulo' => 'Hola'])
 */
function rico_part(string $slug, array $data = []): void {
    set_query_var('rico_data', $data);
    get_template_part('template-parts/' . $slug);
}

/**
 * Wrapper de imagen con lazy-load y fallback.
 */
function rico_img_tag(string $src, string $alt, string $class = ''): string {
    $url = esc_url(get_template_directory_uri() . '/images/' . $src);
    $alt = esc_attr($alt);
    $cls = $class ? ' class="' . esc_attr($class) . '"' : '';
    return "<img src=\"{$url}\" alt=\"{$alt}\" loading=\"lazy\"{$cls}>";
}

function rico_static_catalog(): array {
    $asset = trailingslashit(get_template_directory_uri()) . 'images/rico-original/';
    $image = $asset . 'imagen2-1-1-1024x700.jpg';

    return [
        'cerdo' => [
            'name' => 'Cerdo',
            'icon' => $asset . 'cerdo.svg',
            'description' => 'Cortes seleccionados para preparaciones caseras y negocios que buscan sabor, frescura y rendimiento.',
            'brands' => ['Rico'],
            'hero' => $image,
            'products' => [
                ['slug' => 'chuleta-de-cerdo', 'name' => 'Chuleta de cerdo', 'summary' => 'Corte practico para parrilla, plancha o guisos familiares.'],
                ['slug' => 'panceta', 'name' => 'Panceta', 'summary' => 'Textura jugosa y gran sabor para recetas especiales.'],
            ],
        ],
        'licores' => [
            'name' => 'Licores',
            'icon' => $asset . 'Frame.svg',
            'description' => 'Bebidas seleccionadas para acompanar celebraciones, reuniones y momentos de mesa.',
            'brands' => ['3 Ríos'],
            'hero' => $image,
            'products' => [
                ['slug' => 'vino-tres-rios', 'name' => 'Vino Tres Ríos', 'summary' => 'Vino de cuerpo amable para acompanar comidas y celebraciones.'],
            ],
        ],
        'aceites' => [
            'name' => 'Aceites',
            'icon' => $asset . 'aceite.svg',
            'description' => 'Aceites pensados para la cocina diaria, con rendimiento y calidad constante.',
            'brands' => ['Sursol'],
            'hero' => $image,
            'products' => [
                ['slug' => 'aceite-sursol', 'name' => 'Aceite Sursol', 'summary' => 'Aceite vegetal versatil para frituras, aderezos y preparaciones diarias.'],
            ],
        ],
        'huevos' => [
            'name' => 'Huevos',
            'icon' => $asset . 'huevos.svg',
            'description' => 'Huevos frescos para una alimentacion practica, nutritiva y confiable todos los dias.',
            'brands' => ['Rico'],
            'hero' => $image,
            'products' => [
                ['slug' => 'huevos-frescos', 'name' => 'Huevos frescos', 'summary' => 'Seleccionados para desayunos, reposteria y cocina diaria.'],
            ],
        ],
        'embutidos' => [
            'name' => 'Embutidos',
            'icon' => $asset . 'embutidos.svg',
            'description' => 'En Rico Alimentos contamos con un portafolio de marcas de embutidos para cada tipo de ocasion; desde los productos mas practicos para el consumo cotidiano, hasta los mas sofisticados para ocasiones especiales y negocios.',
            'brands' => ['Rico', 'Casa Europa'],
            'hero' => $image,
            'products' => [
                ['slug' => 'jamon-pizza', 'name' => 'Jamón pizza', 'summary' => 'Practico, sabroso y listo para preparar pizzas, sandwiches o loncheras.'],
                ['slug' => 'hot-dog-rico', 'name' => 'Hot dog Rico', 'summary' => 'Una opcion clasica para comidas rapidas con el sabor de siempre.'],
                ['slug' => 'chorizo-casa-europa', 'name' => 'Chorizo Casa Europa', 'summary' => 'Sabor intenso para parrillas y preparaciones especiales.'],
            ],
        ],
        'preparados' => [
            'name' => 'Preparados',
            'icon' => $asset . 'preparados.svg',
            'description' => 'Soluciones listas para cocinar, pensadas para ahorrar tiempo sin perder sabor.',
            'brands' => ['Rico', 'Costumbres'],
            'hero' => $image,
            'products' => [
                ['slug' => 'apanado-de-pollo', 'name' => 'Apanado de pollo', 'summary' => 'Listo para freir u hornear, ideal para una comida rapida.'],
                ['slug' => 'hamburguesa-rico', 'name' => 'Hamburguesa Rico', 'summary' => 'Porciones practicas para parrilla, plancha o negocio.'],
            ],
        ],
        'pollo' => [
            'name' => 'Pollo',
            'icon' => $asset . 'pollo.svg',
            'description' => 'Productos avicolas de calidad para la mesa peruana, desde cortes frescos hasta alternativas practicas.',
            'brands' => ['Rico', 'Naturave'],
            'hero' => $image,
            'products' => [
                ['slug' => 'pollo-entero', 'name' => 'Pollo entero', 'summary' => 'Producto fresco para preparaciones familiares.'],
                ['slug' => 'pechuga-de-pollo', 'name' => 'Pechuga de pollo', 'summary' => 'Corte versatil, bajo en grasa y facil de preparar.'],
            ],
        ],
    ];
}

function rico_static_brands(): array {
    $asset = trailingslashit(get_template_directory_uri()) . 'images/rico-original/';

    return [
        'Rico' => $asset . 'logo-rico-300x256.png',
        'Casa Europa' => $asset . 'casa-europa-300x212.jpg',
        'Naturave' => $asset . 'logo-NATURAVE-300x226.png',
        'Sursol' => $asset . 'logo-sursol-2022-300x193.png',
        'Costumbres' => $asset . 'logo-costumbres-300x189.png',
        '3 Ríos' => $asset . 'logo-vino-3-rios-300x155.png',
    ];
}

function rico_static_product(?string $category_slug, ?string $product_slug): ?array {
    $catalog = rico_static_catalog();
    if (!$category_slug || !$product_slug || empty($catalog[$category_slug])) {
        return null;
    }

    foreach ($catalog[$category_slug]['products'] as $product) {
        if ($product['slug'] === $product_slug) {
            return $product + ['category_slug' => $category_slug, 'category' => $catalog[$category_slug]];
        }
    }

    return null;
}

function rico_static_routes(): void {
    add_rewrite_rule('^productos/?$', 'index.php?rico_static_page=productos', 'top');
    add_rewrite_rule('^productos/([^/]+)/?$', 'index.php?rico_static_page=producto_categoria&rico_category=$matches[1]', 'top');
    add_rewrite_rule('^productos/([^/]+)/([^/]+)/?$', 'index.php?rico_static_page=producto_detalle&rico_category=$matches[1]&rico_product=$matches[2]', 'top');
    add_rewrite_rule('^nosotros/?$', 'index.php?rico_static_page=nosotros', 'top');
    add_rewrite_rule('^talento/?$', 'index.php?rico_static_page=talento', 'top');
    add_rewrite_rule('^contacto/?$', 'index.php?rico_static_page=contacto', 'top');

    if (get_option('rico_static_routes_version') !== '2026-05-28-3') {
        flush_rewrite_rules(false);
        update_option('rico_static_routes_version', '2026-05-28-3');
    }
}
add_action('init', 'rico_static_routes', 20);

function rico_static_query_vars(array $vars): array {
    $vars[] = 'rico_static_page';
    $vars[] = 'rico_category';
    $vars[] = 'rico_product';
    return $vars;
}
add_filter('query_vars', 'rico_static_query_vars');

function rico_static_template_include(string $template): string {
    if (get_query_var('rico_static_page') || is_post_type_archive('producto')) {
        return get_template_directory() . '/static-page.php';
    }

    return $template;
}
add_filter('template_include', 'rico_static_template_include');
