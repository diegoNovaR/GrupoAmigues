<?php
/**
 * Template Part: Newsletter
 * Módulo: newsletter
 */

$titulo = get_theme_mod('newsletter_titulo', 'Recibe recetas e inspiración directo a tu correo');
$texto  = get_theme_mod('newsletter_texto',  'Regístrate y recibirás promociones, recetas inspiradoras y noticias. Prometemos no enviarte spam.');
$bg_img = rico_img('newsletter') ?? '';
?>

<section
    id="newsletter"
    class="newsletter"
    data-module="newsletter"
    aria-labelledby="newsletter-titulo"
>
    <div class="newsletter__bg" aria-hidden="true"></div>

    <div class="container">
        <div class="newsletter__inner" data-anim="fade-up">

            <div class="newsletter__icon" aria-hidden="true">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                    <rect width="48" height="48" rx="24" fill="var(--color-primary-light)"/>
                    <path d="M10 16l14 10 14-10M10 16h28v18H10V16z" stroke="var(--color-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <h2 class="newsletter__titulo" id="newsletter-titulo">
                <?php echo wp_kses_post($titulo); ?>
            </h2>

            <p class="newsletter__texto">
                <?php echo wp_kses_post($texto); ?>
            </p>

            <form
                class="newsletter__form"
                id="newsletter-form"
                novalidate
                aria-label="<?php esc_attr_e('Formulario de suscripción', 'rico-alimentos'); ?>"
            >
                <?php wp_nonce_field('rico_nonce', 'newsletter_nonce'); ?>

                <div class="newsletter__field-wrap">
                    <label for="newsletter-email" class="sr-only">
                        <?php esc_html_e('Tu correo electrónico', 'rico-alimentos'); ?>
                    </label>
                    <input
                        type="email"
                        id="newsletter-email"
                        name="email"
                        class="newsletter__input"
                        placeholder="<?php esc_attr_e('Tu correo electrónico', 'rico-alimentos'); ?>"
                        required
                        autocomplete="email"
                        aria-required="true"
                        aria-describedby="newsletter-msg"
                    >
                    <button type="submit" class="btn btn--primary newsletter__submit">
                        <span class="btn-text"><?php esc_html_e('Suscribirme', 'rico-alimentos'); ?></span>
                        <span class="btn-loading" aria-hidden="true">
                            <svg class="spinner" width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-dasharray="40" stroke-dashoffset="10"/>
                            </svg>
                        </span>
                    </button>
                </div>

                <p
                    class="newsletter__msg"
                    id="newsletter-msg"
                    role="alert"
                    aria-live="polite"
                ></p>

            </form>

        </div>
    </div>
</section>
