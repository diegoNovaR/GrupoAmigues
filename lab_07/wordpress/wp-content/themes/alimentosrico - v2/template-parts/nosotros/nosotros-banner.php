<?php
/**
 * Template Part: Nosotros
 * Módulo: nosotros
 */

$img_path = rico_img('nosotros');

$intro_img  = $img_path . 'nosotros-historia.jpg';
$calidad_img = $img_path . 'nosotros-calidad.jpg';

$timeline = [
    [
        'year'  => '1961',
        'title' => 'Se incursiona la primera granja de pollos en Tacna',
        'text'  => 'El Ing. Enrique Zapata Martineau funda junto a su padre la primera granja de pollos en la ciudad de Tacna.',
        'img'   => $img_path . 'timeline-1961.jpg',
    ],
    [
        'year'  => '1967',
        'title' => 'Fundación de Rico Pollo',
        'text'  => 'La empresa nace en Arequipa como la primera empresa avícola del sur del país.',
        'img'   => $img_path . 'timeline-1967.jpg',
    ],
    [
        'year'  => '1969',
        'title' => 'Primera Tienda Rico',
        'text'  => 'Rico Pollo integra la comercialización al público abriendo su primera tienda.',
        'img'   => $img_path . 'timeline-1969.jpg',
    ],
    [
        'year'  => '1995',
        'title' => 'Primera planta de incubación',
        'text'  => 'Con ánimo de crecimiento se instala la primera planta de incubación en Mollendo.',
        'img'   => $img_path . 'timeline-1995.jpg',
    ],
    [
        'year'  => '2024',
        'title' => 'Relanzamiento de Rico Alimentos y Rico',
        'text'  => 'La corporación se relanza como Rico Alimentos, integrando sus unidades de negocio.',
        'img'   => $img_path . 'timeline-2024.jpg',
    ],
];
?>

<section id="nosotros" class="nosotros-page" data-module="nosotros">

    <!-- HERO -->
    <div class="nosotros-hero container">

        <div class="nosotros-hero__image">
            <img
                src="<?php echo esc_url($intro_img); ?>"
                alt="<?php esc_attr_e('Historia de Rico Alimentos', 'rico-alimentos'); ?>"
            >
        </div>

        <div class="nosotros-hero__content">

            <span class="nosotros-hero__tag">
                <?php esc_html_e('Nuestra historia', 'rico-alimentos'); ?>
            </span>

            <h1>
                <?php esc_html_e('Más de 57 años haciendo historia', 'rico-alimentos'); ?>
            </h1>

            <p>
                <?php esc_html_e('Nacimos en 1967, cuando solo éramos una idea en un cascarón. Salimos con esfuerzo bajo los ojos atentos de una familia que nos crió, cuidó y alimentó con pasión y ejemplo.', 'rico-alimentos'); ?>
            </p>

            <p>
                <?php esc_html_e('Nos convertimos en la primera empresa avícola de Arequipa, impulsando la industria y el progreso de toda la región sur del Perú.', 'rico-alimentos'); ?>
            </p>

        </div>

    </div>

    <!-- HEADING -->
    <div class="nosotros-heading container">

        <span>
            <?php esc_html_e('Innovando desde el inicio,', 'rico-alimentos'); ?>
        </span>

        <h2>
            <?php esc_html_e('somos Rico Alimentos', 'rico-alimentos'); ?>
        </h2>

    </div>

    <!-- TIMELINE -->
    <div class="nosotros-timeline container">

        <?php foreach ($timeline as $item) : ?>

            <article class="timeline-card">

                <div class="timeline-card__image">
                    <img
                        src="<?php echo esc_url($item['img']); ?>"
                        alt="<?php echo esc_attr($item['title']); ?>"
                    >
                </div>

                <div class="timeline-card__body">

                    <span class="timeline-card__year">
                        <?php echo esc_html($item['year']); ?>
                    </span>

                    <h3>
                        <?php echo esc_html($item['title']); ?>
                    </h3>

                    <p>
                        <?php echo esc_html($item['text']); ?>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <!-- QUALITY -->
    <div class="nosotros-quality">

        <div class="container nosotros-quality__grid">

            <div class="nosotros-quality__content">

                <span>
                    <?php esc_html_e('Protegemos el', 'rico-alimentos'); ?>
                </span>

                <h2>
                    <?php esc_html_e('sabor y la calidad de inicio a fin', 'rico-alimentos'); ?>
                </h2>

                <p>
                    <?php esc_html_e('Llevamos más de 50 años alimentando vidas.', 'rico-alimentos'); ?>
                </p>

                <p>
                    <?php esc_html_e('Aseguramos la calidad de inicio a fin, manejando toda la cadena productiva: crianza, alimentación, beneficio, procesado y entrega del producto final.', 'rico-alimentos'); ?>
                </p>

            </div>

            <div class="nosotros-quality__image">

                <img
                    src="<?php echo esc_url($calidad_img); ?>"
                    alt="<?php esc_attr_e('Calidad Rico Alimentos', 'rico-alimentos'); ?>"
                >

            </div>

        </div>

    </div>

</section>