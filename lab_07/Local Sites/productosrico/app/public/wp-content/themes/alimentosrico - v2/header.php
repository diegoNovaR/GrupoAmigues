<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$is_active = static function(string $section) use ($path): string {
    return strpos($path, $section) === 0 ? 'is-active' : '';
};
?>

<header id="site-header" class="site-header" data-module="nav">
    <div class="header__inner container">

        <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo" aria-label="Rico Alimentos">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                echo '<span class="header__logo-brand"><strong>RICO</strong> ALIMENTOS</span>';
            }
            ?>
        </a>

        <nav class="header__nav" aria-label="<?php esc_attr_e('Navegacion principal', 'rico-alimentos'); ?>">
            <ul class="nav__list">
                <li><a class="<?php echo esc_attr($is_active('nosotros')); ?>" href="<?php echo esc_url(home_url('/nosotros/')); ?>">Nosotros</a></li>
                <li><a class="<?php echo esc_attr($is_active('productos')); ?>" href="<?php echo esc_url(home_url('/productos/')); ?>">Productos</a></li>
                <li><a class="<?php echo esc_attr($is_active('talento')); ?>" href="<?php echo esc_url(home_url('/talento/')); ?>">Talento</a></li>
                <li><a class="<?php echo esc_attr($is_active('contacto')); ?>" href="<?php echo esc_url(home_url('/contacto/')); ?>">Contacto</a></li>
            </ul>
        </nav>

        <button class="header__burger" aria-label="<?php esc_attr_e('Abrir menu', 'rico-alimentos'); ?>" aria-expanded="false">
            <span class="burger__line"></span>
            <span class="burger__line"></span>
            <span class="burger__line"></span>
        </button>

    </div>
</header>
