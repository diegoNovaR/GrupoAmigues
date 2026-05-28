<?php
/**
 * Template Part: Tiendas / Puntos de venta
 * Módulo: tiendas
 */

// Tiendas representativas (en producción vendría de un CPT o ACF)
$regiones = [
    [
        'nombre'  => 'Arequipa',
        'tiendas' => [
            'Av. Circunvalación – Yanahuara',
            'Av. Progreso 603 – Miraflores',
            'Cal. San Antonio 200 – Miraflores',
            'Cal. Morales de Rivera 200 – Umacollo',
            'Av. Víctor Andrés Belaunde 301 – Primavera',
        ],
    ],
    [
        'nombre'  => 'Puno / Juliaca',
        'tiendas' => [
            'Jr. Sandia 462 – Juliaca',
            'Jr. Sandia 586 (Santa Bárbara)',
            'Av. Normal 229 – Juliaca',
            'Calle Cahuide 372 – Cercado',
        ],
    ],
    [
        'nombre'  => 'Lima',
        'tiendas' => [
            'Próximamente en Lima',
        ],
    ],
];
?>

<section
    id="tiendas"
    class="tiendas"
    data-module="tiendas"
    aria-labelledby="tiendas-titulo"
>
    <div class="container">

        <header class="section-header section-header--center" data-anim="fade-up">
            <span class="section-header__eyebrow">
                <?php esc_html_e('Encuéntranos', 'rico-alimentos'); ?>
            </span>
            <h2 class="section-header__titulo" id="tiendas-titulo">
                <?php esc_html_e('Nuestras Tiendas', 'rico-alimentos'); ?>
            </h2>
            <p class="section-header__desc">
                <?php esc_html_e('Encuentra el sabor Rico cerca de ti.', 'rico-alimentos'); ?>
            </p>
        </header>

        <!-- Tabs por región -->
        <div class="tiendas__tabs" role="tablist" aria-label="<?php esc_attr_e('Seleccionar región', 'rico-alimentos'); ?>">
            <?php foreach ($regiones as $i => $region) : ?>
                <button
                    class="tiendas__tab <?php echo $i === 0 ? 'tiendas__tab--active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                    aria-controls="panel-<?php echo esc_attr(sanitize_title($region['nombre'])); ?>"
                    id="tab-<?php echo esc_attr(sanitize_title($region['nombre'])); ?>"
                    data-anim-item="tab"
                >
                    <?php echo esc_html($region['nombre']); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Paneles -->
        <div class="tiendas__panels">
            <?php foreach ($regiones as $i => $region) :
                $slug = sanitize_title($region['nombre']);
            ?>
                <div
                    class="tiendas__panel <?php echo $i === 0 ? 'tiendas__panel--active' : ''; ?>"
                    id="panel-<?php echo esc_attr($slug); ?>"
                    role="tabpanel"
                    aria-labelledby="tab-<?php echo esc_attr($slug); ?>"
                    data-anim="fade-up"
                >
                    <ul class="tiendas__lista">
                        <?php foreach ($region['tiendas'] as $dir) : ?>
                            <li class="tiendas__item">
                                <svg class="tiendas__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z" fill="currentColor"/>
                                </svg>
                                <?php echo esc_html($dir); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="tiendas__cta" data-anim="fade-up">
            <a href="<?php echo esc_url(home_url('/tiendas-rico')); ?>" class="btn btn--outline">
                <?php esc_html_e('Ver todas las tiendas', 'rico-alimentos'); ?>
            </a>
        </div>

    </div>
</section>
