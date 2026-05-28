<?php
/**
 * Portada estatica inspirada en ricoalimentos.pe.
 */

defined('ABSPATH') || exit;

$asset = trailingslashit(get_template_directory_uri()) . 'images/rico-original/';

$categorias = [
    ['nombre' => 'Cerdo', 'icono' => 'cerdo.svg', 'url' => home_url('/productos/cerdo/')],
    ['nombre' => 'Licores', 'icono' => 'Frame.svg', 'url' => home_url('/productos/licores/')],
    ['nombre' => 'Aceites', 'icono' => 'aceite.svg', 'url' => home_url('/productos/aceites/')],
    ['nombre' => 'Huevo', 'icono' => 'huevos.svg', 'url' => home_url('/productos/huevos/')],
    ['nombre' => 'Embutidos', 'icono' => 'embutidos.svg', 'url' => home_url('/productos/embutidos/')],
    ['nombre' => 'Preparados', 'icono' => 'preparados.svg', 'url' => home_url('/productos/preparados/')],
    ['nombre' => 'Pollo', 'icono' => 'pollo.svg', 'url' => home_url('/productos/pollo/')],
];

$marcas = [
    ['nombre' => 'Rico', 'imagen' => 'logo-rico-300x256.png'],
    ['nombre' => 'Casa Europa', 'imagen' => 'casa-europa-300x212.jpg'],
    ['nombre' => 'Naturave', 'imagen' => 'logo-NATURAVE-300x226.png'],
    ['nombre' => 'Sursol', 'imagen' => 'logo-sursol-2022-300x193.png'],
    ['nombre' => 'Costumbres', 'imagen' => 'logo-costumbres-300x189.png'],
    ['nombre' => '3 Rios', 'imagen' => 'logo-vino-3-rios-300x155.png'],
];

$stats = [
    ['numero' => '17', 'label' => 'granjas', 'icono' => 'i4.svg'],
    ['numero' => '+ 74', 'label' => 'tiendas Rico', 'icono' => 'i1.svg'],
    ['numero' => '+ 4300', 'label' => 'colaboradores', 'icono' => 'i2.svg'],
    ['numero' => '58', 'label' => 'anos de experiencia', 'icono' => 'i3.svg'],
];
?>

<section class="rico-about-home" aria-labelledby="rico-about-title">
    <div class="container rico-about-home__grid">
        <div class="rico-about-home__image">
            <img src="<?php echo esc_url($asset . 'imagen2-1-1-1024x700.jpg'); ?>" alt="Rico Alimentos">
        </div>
        <div class="rico-about-home__copy">
            <h1 id="rico-about-title">Mas de 57 años haciendo historia</h1>
            <p>Nacimos en 1967, cuando solo eramos una idea en un cascaron. Salimos con esfuerzo bajo los ojos atentos de una familia que nos crio, cuido y alimento con pasion y ejemplo.</p>
            <p>Nos convertimos en la primera empresa avicola de Arequipa y seguimos creciendo para llevar calidad y sabor a los hogares peruanos.</p>
        </div>
    </div>
</section>

<section id="lineas" class="rico-lineas" aria-labelledby="lineas-title">
    <div class="container rico-lineas__inner">
        <div class="rico-lineas__title">
            <span>Nuestras</span>
            <h2 id="lineas-title">Lineas</h2>
        </div>
        <div class="rico-category-row">
            <?php foreach ($categorias as $categoria) : ?>
                <a href="<?php echo esc_url($categoria['url']); ?>" class="rico-category">
                    <span class="rico-category__shape"><img src="<?php echo esc_url($asset . $categoria['icono']); ?>" alt=""></span>
                    <strong><?php echo esc_html($categoria['nombre']); ?></strong>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="nosotros" class="rico-nosotros" aria-labelledby="nosotros-title">
    <div class="container">
        <header class="rico-section-heading">
            <p>Una familia, una corporacion,</p>
            <h2 id="nosotros-title">somos Rico Alimentos</h2>
        </header>
        <div class="rico-stats">
            <?php foreach ($stats as $stat) : ?>
                <div class="rico-stat">
                    <img src="<?php echo esc_url($asset . $stat['icono']); ?>" alt="">
                    <strong><?php echo esc_html($stat['numero']); ?></strong>
                    <span><?php echo esc_html($stat['label']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="marcas" class="rico-marcas" aria-labelledby="marcas-title">
    <div class="container">
        <h2 id="marcas-title">Nuestras marcas</h2>
        <div class="rico-marcas__grid">
            <?php foreach ($marcas as $marca) : ?>
                <article class="rico-marca">
                    <img src="<?php echo esc_url($asset . $marca['imagen']); ?>" alt="<?php echo esc_attr($marca['nombre']); ?>">
                    <h3><?php echo esc_html($marca['nombre']); ?></h3>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="rico-virtual" aria-labelledby="virtual-title">
    <div class="rico-virtual__image">
        <img src="<?php echo esc_url($asset . 'imagen2-1-1-1024x700.jpg'); ?>" alt="Productos Rico Alimentos">
    </div>
    <div class="rico-virtual__copy">
        <svg width="46" height="46" viewBox="0 0 46 46" fill="none" aria-hidden="true">
            <path d="M45 15.5 42.8 7.8A9.3 9.3 0 0 0 33.9 1H12A9.3 9.3 0 0 0 3.1 7.8L1 15.5c0 2 .7 3.7 1.9 5v17.6a7.5 7.5 0 0 0 7.5 7.5h11.2a7.5 7.5 0 0 0 7.5-7.5V22c.7-.4 1.3-.9 1.9-1.5 1.4 1.6 3.4 2.5 5.6 2.5h1.9c.7 0 1.3-.1 1.9-.2v20.9a1.9 1.9 0 1 0 3.8 0V20.5c1.1-1.3 1.8-3.1 1.8-5Z" fill="#1A2242"/>
        </svg>
        <div class="rico-virtual__label">
            <span aria-hidden="true">OK</span>
            <p>Recibe tus productos en la comodidad de tu casa</p>
        </div>
        <h2 id="virtual-title">Visita pronto nuestra tienda virtual</h2>
    </div>
</section>
