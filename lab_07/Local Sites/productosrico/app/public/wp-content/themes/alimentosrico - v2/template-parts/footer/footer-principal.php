<?php
/**
 * Template Part: Footer Principal
 */

defined('ABSPATH') || exit;
$year = date('Y');
?>

<footer id="site-footer" class="site-footer" data-module="footer">
    <div class="footer__top">
        <div class="container footer__grid">
            <div class="footer__newsletter">
                <h2>Regístrate a nuestro newsletter</h2>
                <p>Regístrate y recibirás promociones, recetas inspiradoras, noticias de nuestra empresa y más. ¡Prometemos no enviarte spam!</p>
                <form class="footer__form" action="#" method="post">
                    <label class="sr-only" for="footer-email">Escribe tu correo</label>
                    <input id="footer-email" type="email" name="email" placeholder="Escribe tu correo" autocomplete="email">
                    <button type="submit" aria-label="Enviar newsletter">
                        <svg width="18" height="19" viewBox="0 0 18 19" fill="none" aria-hidden="true">
                            <path d="M17.8 1.8 3.9 15.7c.3.1.6.2 1 .2h2.4c.2 0 .4.1.5.2l1.3 1.3a3.7 3.7 0 0 0 6.4-2.1L18 3.3c.1-.5.1-1-.2-1.5Z" fill="#FFCD00"/>
                            <path d="M15.2.6 3.2 3.1a3.7 3.7 0 0 0-2.1 6.4l1.3 1.3c.1.1.2.3.2.5v2.4c0 .3.1.7.2 1L16.7.8A2.9 2.9 0 0 0 15.2.6Z" fill="#FFCD00"/>
                        </svg>
                    </button>
                </form>
                <div class="footer__social">
                    <a href="#" aria-label="Facebook" class="footer__social-link">f</a>
                    <a href="#" aria-label="Instagram" class="footer__social-link">ig</a>
                </div>
            </div>

            <nav class="footer__links" aria-label="<?php esc_attr_e('Links del footer', 'rico-alimentos'); ?>">
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/nosotros')); ?>">Nosotros</a></li>
                    <li><a href="<?php echo esc_url(home_url('/talento')); ?>">Talento</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contacto')); ?>">Contacto</a></li>
                </ul>
                <a class="footer__invoice" href="https://appricopollo.com/webComprobantes/(S(q0lt5vtbhueiuo2wn4ftexgg))/Formularios/frmAutentificacionEstandar.aspx" target="_blank" rel="noopener noreferrer">Comprobantes Electrónicos</a>
            </nav>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p class="footer__copy">&copy; <?php echo esc_html($year); ?> Rico Alimentos | Todos los derechos reservados.</p>
            <nav class="footer__legal" aria-label="<?php esc_attr_e('Legal', 'rico-alimentos'); ?>">
                <a href="<?php echo esc_url(home_url('/politica-de-privacidad')); ?>">Política de privacidad</a>
                <a href="<?php echo esc_url(home_url('/politica-de-privacidad-2')); ?>">Política de Datos</a>
                <a href="<?php echo esc_url(home_url('/politica-de-cookies')); ?>">Política de cookies</a>
            </nav>
        </div>
    </div>
</footer>
