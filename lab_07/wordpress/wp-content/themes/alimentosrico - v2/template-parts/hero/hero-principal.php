<?php
/**
 * Template Part: Hero Principal
 * Módulo: hero
 *
 * Datos disponibles via get_query_var('rico_data'):
 * - titulo, subtitulo, cta_texto, cta_url (sobreescribibles desde index.php)
 */

$data     = get_query_var('rico_data', []);
$titulo   = $data['titulo']    ?? get_theme_mod('hero_titulo',    'Llevamos más de 50 años alimentando vidas');
$subtitulo= $data['subtitulo'] ?? get_theme_mod('hero_subtitulo', 'Productos excepcionales para la mesa de los hogares peruanos');
$cta_txt  = $data['cta_texto'] ?? get_theme_mod('hero_cta_texto', 'Conoce nuestros productos');
$cta_url  = $data['cta_url']   ?? get_theme_mod('hero_cta_url',   home_url('/productos'));
$bg_img   = rico_img('hero') . 'hero-bg.jpg';
?>

<section
    id="hero"
    class="hero"
    data-module="hero"
    style="--hero-bg: url('<?php echo esc_url($bg_img); ?>')"
    aria-label="<?php esc_attr_e('Sección principal', 'rico-alimentos'); ?>"
>
    <!-- Overlay de color -->
    <div class="hero__overlay" aria-hidden="true"></div>

    <!-- Partículas decorativas (controladas por JS) -->
    <div class="hero__particles" aria-hidden="true" id="hero-particles"></div>

    <div class="hero__inner container">

        <div class="hero__content" data-anim="hero-content">
            <p class="hero__eyebrow" data-anim-item="eyebrow">
                <?php esc_html_e('Desde 1967 · Arequipa, Perú', 'rico-alimentos'); ?>
            </p>

            <h1 class="hero__titulo" data-anim-item="title">
                <?php echo wp_kses_post($titulo); ?>
            </h1>

            <p class="hero__subtitulo" data-anim-item="subtitle">
                <?php echo esc_html($subtitulo); ?>
            </p>

            <div class="hero__actions" data-anim-item="cta">
                <a href="<?php echo esc_url($cta_url); ?>" class="btn btn--primary btn--lg">
                    <?php echo esc_html($cta_txt); ?>
                </a>
                <a href="<?php echo esc_url(home_url('/nosotros')); ?>" class="btn btn--outline btn--lg">
                    <?php esc_html_e('Nuestra historia', 'rico-alimentos'); ?>
                </a>
            </div>
        </div>

        <!-- Imagen hero producto flotante -->
        <div class="hero__visual" data-anim-item="visual" aria-hidden="true">
            <img
                src="<?php echo esc_url(rico_img('hero') . 'hero-producto.png'); ?>"
                alt=""
                class="hero__producto-img"
                loading="eager"
                fetchpriority="high"
            >
        </div>

    </div>

    <!-- Scroll indicator -->
    <div class="hero__scroll-indicator" aria-hidden="true">
        <span class="scroll-indicator__line"></span>
        <span class="scroll-indicator__text">
            <?php esc_html_e('Desplázate', 'rico-alimentos'); ?>
        </span>
    </div>
</section>
