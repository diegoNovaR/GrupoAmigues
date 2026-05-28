<?php
/**
 * Template Part: Marcas Carousel
 * Módulo: marcas
 */

$marcas = new WP_Query([
    'post_type'      => 'marca',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);
?>

<section
    id="marcas"
    class="marcas"
    data-module="marcas"
    aria-labelledby="marcas-titulo"
>
    <div class="container">

        <header class="section-header section-header--center" data-anim="fade-up">
            <span class="section-header__eyebrow">
                <?php esc_html_e('Portafolio', 'rico-alimentos'); ?>
            </span>
            <h2 class="section-header__titulo" id="marcas-titulo">
                <?php esc_html_e('Nuestras Marcas', 'rico-alimentos'); ?>
            </h2>
        </header>

    </div>

    <!-- Slider de marcas (sin container para full-width) -->
    <div class="marcas__slider-wrap" data-anim="fade-in">
        <div class="marcas__slider" id="marcas-slider" role="list">

            <?php if ($marcas->have_posts()) : ?>
                <?php while ($marcas->have_posts()) : $marcas->the_post(); ?>
                    <div class="marca-item" role="listitem" data-anim-item="marca">
                        <a href="<?php the_permalink(); ?>" class="marca-item__link" title="<?php the_title_attribute(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('thumbnail', [
                                    'class'   => 'marca-item__logo',
                                    'loading' => 'lazy',
                                    'alt'     => get_the_title(),
                                ]); ?>
                            <?php else : ?>
                                <span class="marca-item__nombre"><?php the_title(); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>

            <?php else : ?>
                <!-- Placeholders para cuando no hay marcas cargadas -->
                <?php foreach (['Rico', 'Ricopollo', 'Casa Europa', 'Costumbres'] as $placeholder) : ?>
                    <div class="marca-item marca-item--placeholder" role="listitem">
                        <span class="marca-item__nombre"><?php echo esc_html($placeholder); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- Botones de navegación del slider -->
        <button class="slider-btn slider-btn--prev" aria-label="<?php esc_attr_e('Marca anterior', 'rico-alimentos'); ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <button class="slider-btn slider-btn--next" aria-label="<?php esc_attr_e('Siguiente marca', 'rico-alimentos'); ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</section>
