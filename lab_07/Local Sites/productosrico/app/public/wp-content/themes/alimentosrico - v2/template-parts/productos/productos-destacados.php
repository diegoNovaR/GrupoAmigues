<?php
/**
 * Template Part: Productos Destacados
 * Módulo: productos
 */

$args = [
    'post_type'      => 'producto',
    'posts_per_page' => 8,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'meta_query'     => [
        [
            'key'     => '_producto_destacado',
            'value'   => '1',
            'compare' => '=',
        ],
    ],
];
$productos = new WP_Query($args);

// Obtener categorías para filtro
$categorias = get_terms([
    'taxonomy'   => 'categoria_producto',
    'hide_empty' => true,
]);
?>

<section
    id="productos"
    class="productos"
    data-module="productos"
    aria-labelledby="productos-titulo"
>
    <div class="container">

        <header class="section-header" data-anim="fade-up">
            <span class="section-header__eyebrow">
                <?php esc_html_e('Lo mejor para tu mesa', 'rico-alimentos'); ?>
            </span>
            <h2 class="section-header__titulo" id="productos-titulo">
                <?php esc_html_e('Nuestros Productos', 'rico-alimentos'); ?>
            </h2>
            <p class="section-header__desc">
                <?php esc_html_e('Trabajados cuidadosamente, protegiendo la calidad y el gran sabor que nos distingue.', 'rico-alimentos'); ?>
            </p>
        </header>

        <?php if (!empty($categorias) && !is_wp_error($categorias)) : ?>
        <div class="productos__filtros" data-anim="fade-up" role="group" aria-label="<?php esc_attr_e('Filtrar por categoría', 'rico-alimentos'); ?>">
            <button class="filtro-btn filtro-btn--active" data-filter="all">
                <?php esc_html_e('Todos', 'rico-alimentos'); ?>
            </button>
            <?php foreach ($categorias as $cat) : ?>
            <button class="filtro-btn" data-filter="<?php echo esc_attr($cat->slug); ?>">
                <?php echo esc_html($cat->name); ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="productos__grid" data-anim="stagger-grid">

            <?php if ($productos->have_posts()) : ?>
                <?php while ($productos->have_posts()) : $productos->the_post(); ?>
                    <?php
                    $cats      = get_the_terms(get_the_ID(), 'categoria_producto');
                    $cat_slugs = $cats ? implode(' ', wp_list_pluck($cats, 'slug')) : '';
                    $cat_name  = $cats ? esc_html($cats[0]->name) : '';
                    ?>
                    <article
                        class="producto-card"
                        data-category="<?php echo esc_attr($cat_slugs); ?>"
                        data-anim-item="card"
                    >
                        <div class="producto-card__img-wrap">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', [
                                    'class'   => 'producto-card__img',
                                    'loading' => 'lazy',
                                    'alt'     => get_the_title(),
                                ]); ?>
                            <?php else : ?>
                                <img
                                    src="<?php echo esc_url(rico_img('productos') . 'placeholder.jpg'); ?>"
                                    alt="<?php the_title_attribute(); ?>"
                                    class="producto-card__img"
                                    loading="lazy"
                                >
                            <?php endif; ?>
                            <?php if ($cat_name) : ?>
                                <span class="producto-card__badge"><?php echo $cat_name; ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="producto-card__body">
                            <h3 class="producto-card__nombre"><?php the_title(); ?></h3>
                            <?php if (has_excerpt()) : ?>
                                <p class="producto-card__desc"><?php the_excerpt(); ?></p>
                            <?php endif; ?>
                            <a href="<?php the_permalink(); ?>" class="btn btn--text">
                                <?php esc_html_e('Ver más', 'rico-alimentos'); ?>
                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>

            <?php else : ?>
                <p class="productos__empty">
                    <?php esc_html_e('Próximamente más productos.', 'rico-alimentos'); ?>
                </p>
            <?php endif; ?>

        </div>

        <div class="productos__cta" data-anim="fade-up">
            <a href="<?php echo esc_url(home_url('/productos')); ?>" class="btn btn--primary">
                <?php esc_html_e('Ver todos los productos', 'rico-alimentos'); ?>
            </a>
        </div>

    </div>
</section>
