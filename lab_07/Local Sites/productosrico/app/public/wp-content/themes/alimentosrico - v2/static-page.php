<?php
defined('ABSPATH') || exit;

$page = get_query_var('rico_static_page');
if (!$page && is_post_type_archive('producto')) {
    $page = 'productos';
}
$category_slug = get_query_var('rico_category');
$product_slug = get_query_var('rico_product');
$catalog = rico_static_catalog();
$brands = rico_static_brands();

get_header();
?>

<main id="main-content" class="site-main static-page">
    <?php if ($page === 'productos') : ?>
        <section class="catalog-menu">
            <div class="container catalog-menu__grid">
                <div>
                    <h1>Categorias</h1>
                    <div class="catalog-category-list">
                        <?php foreach ($catalog as $slug => $category) : ?>
                            <a href="<?php echo esc_url(home_url('/productos/' . $slug . '/')); ?>">
                                <span><img src="<?php echo esc_url($category['icon']); ?>" alt=""></span>
                                <?php echo esc_html($category['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <h2>Nuestras marcas</h2>
                    <div class="catalog-brand-grid">
                        <?php foreach ($brands as $name => $logo) : ?>
                            <article>
                                <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($name); ?>">
                                <strong><?php echo esc_html($name); ?></strong>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($page === 'producto_categoria' && isset($catalog[$category_slug])) :
        $category = $catalog[$category_slug];
        ?>
        <section class="category-hero">
            <div class="category-hero__copy">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a>
                    <span>/</span>
                    <a href="<?php echo esc_url(home_url('/productos/')); ?>">Productos</a>
                    <span>/</span>
                    <strong><?php echo esc_html($category['name']); ?></strong>
                </nav>
                <img class="category-hero__icon" src="<?php echo esc_url($category['icon']); ?>" alt="">
                <h1><?php echo esc_html($category['name']); ?></h1>
                <p><?php echo esc_html($category['description']); ?></p>
                <div class="category-hero__brands">
                    <?php foreach ($category['brands'] as $brand) : ?>
                        <?php if (!empty($brands[$brand])) : ?>
                            <span><img src="<?php echo esc_url($brands[$brand]); ?>" alt="<?php echo esc_attr($brand); ?>"><b><?php echo esc_html($brand); ?></b></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="category-hero__image">
                <img src="<?php echo esc_url($category['hero']); ?>" alt="<?php echo esc_attr($category['name']); ?>">
                <span class="category-hero__watermark">R</span>
            </div>
        </section>

        <section class="product-list">
            <div class="container">
                <h2>Productos de <?php echo esc_html($category['name']); ?></h2>
                <div class="product-list__grid">
                    <?php foreach ($category['products'] as $product) : ?>
                        <a class="product-card-static" href="<?php echo esc_url(home_url('/productos/' . $category_slug . '/' . $product['slug'] . '/')); ?>">
                            <img src="<?php echo esc_url($category['hero']); ?>" alt="<?php echo esc_attr($product['name']); ?>">
                            <div>
                                <span><?php echo esc_html($category['name']); ?></span>
                                <h3><?php echo esc_html($product['name']); ?></h3>
                                <p><?php echo esc_html($product['summary']); ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($page === 'producto_detalle' && ($product = rico_static_product($category_slug, $product_slug))) :
        $category = $product['category'];
        ?>
        <section class="product-detail">
            <div class="container product-detail__grid">
                <div class="product-detail__image">
                    <img src="<?php echo esc_url($category['hero']); ?>" alt="<?php echo esc_attr($product['name']); ?>">
                </div>
                <div class="product-detail__copy">
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a>
                        <span>/</span>
                        <a href="<?php echo esc_url(home_url('/productos/')); ?>">Productos</a>
                        <span>/</span>
                        <a href="<?php echo esc_url(home_url('/productos/' . $category_slug . '/')); ?>"><?php echo esc_html($category['name']); ?></a>
                    </nav>
                    <span class="product-detail__tag"><?php echo esc_html($category['name']); ?></span>
                    <h1><?php echo esc_html($product['name']); ?></h1>
                    <p><?php echo esc_html($product['summary']); ?></p>
                    <ul>
                        <li>Producto seleccionado con estandares de calidad Rico.</li>
                        <li>Ideal para consumo familiar, negocios y preparaciones rapidas.</li>
                        <li>Disponible segun stock en tiendas Rico.</li>
                    </ul>
                    <a class="btn btn--primary" href="<?php echo esc_url(home_url('/contacto/')); ?>">Consultar disponibilidad</a>
                </div>
            </div>
        </section>

    <?php elseif ($page === 'nosotros') : ?>
        <?php $asset = trailingslashit(get_template_directory_uri()) . 'images/rico-original/'; ?>
        <section class="about-intro" aria-labelledby="about-title">
            <div class="container about-intro__grid">
                <div class="about-intro__media">
                    <img class="about-intro__logo-img" src="<?php echo esc_url($asset . 'ricopollo.png'); ?>" alt="Logo Rico desde 1967">
                </div>
                <div class="about-intro__copy">
                    <span class="static-eyebrow">Nosotros</span>
                    <h1 id="about-title">Más de 57 años haciendo historia</h1>
                    <p>Rico Alimentos nace de una familia arequipena que hizo crecer una idea avicola hasta convertirla en una corporacion de alimentos con marcas presentes en la mesa de miles de hogares.</p>
                    <p>Seguimos trabajando con cercania, calidad y mejora constante para ofrecer productos confiables desde el origen hasta el punto de venta.</p>
                    <div class="info-metrics about-intro__metrics" aria-label="Indicadores de Rico Alimentos">
                        <strong>58<span>años de experiencia</span></strong>
                        <strong>+74<span>tiendas Rico</span></strong>
                        <strong>+4300<span>colaboradores</span></strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-timeline" aria-labelledby="timeline-title">
            <div class="container">
                <div class="about-section-heading">
                    <span class="static-eyebrow">Innovacion y crecimiento</span>
                    <h2 id="timeline-title">Una historia construida paso a paso</h2>
                    <p>Desde sus primeras granjas hasta la diversificacion de marcas, Rico Alimentos ha crecido fortaleciendo su produccion, tecnologia y presencia comercial.</p>
                </div>
                <div class="about-timeline__grid">
                    <article>
                        <span>1967</span>
                        <h3>Fundacion en Arequipa</h3>
                        <p>La empresa inicia sus operaciones avicolas y empieza a formar una cadena productiva propia.</p>
                    </article>
                    <article>
                        <span>1969</span>
                        <h3>Primera tienda Rico</h3>
                        <p>Se abre un punto de venta directo al publico para acercar los productos a las familias.</p>
                    </article>
                    <article>
                        <span>1999</span>
                        <h3>Nueva planta productiva</h3>
                        <p>El crecimiento de la compania impulsa el traslado y la mejora de infraestructura operativa.</p>
                    </article>
                    <article>
                        <span>2014</span>
                        <h3>Diversificacion premium</h3>
                        <p>La corporacion fortalece su portafolio con marcas orientadas a nuevos momentos de consumo.</p>
                    </article>
                    <article>
                        <span>2015</span>
                        <h3>Reconocimiento de marcas</h3>
                        <p>El desarrollo de nuevas lineas amplia la presencia de Rico en categorias como licores y embutidos.</p>
                    </article>
                    <article>
                        <span>2024</span>
                        <h3>Rico Alimentos</h3>
                        <p>La identidad corporativa se renueva para representar mejor la diversidad de unidades de negocio.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-quality" aria-labelledby="quality-title">
            <div class="container about-quality__grid">
                <div>
                    <span class="static-eyebrow">Calidad de inicio a fin</span>
                    <h2 id="quality-title">Protegemos el sabor en toda la cadena</h2>
                    <p>Controlamos etapas clave como crianza, alimentacion, beneficio, procesado, cadena de frio y distribucion. Esto permite mantener estandares constantes y productos pensados para la cocina diaria, negocios y ocasiones especiales.</p>
                </div>
                <div class="about-quality__cards">
                    <article>
                        <h3>Origen controlado</h3>
                        <p>Seguimiento de procesos productivos para cuidar frescura y trazabilidad.</p>
                    </article>
                    <article>
                        <h3>Cadena de frio</h3>
                        <p>Conservacion adecuada para preservar calidad hasta la entrega.</p>
                    </article>
                    <article>
                        <h3>Marcas para cada mesa</h3>
                        <p>Portafolio diverso con alternativas para hogares, negocios y consumo premium.</p>
                    </article>
                </div>
            </div>
        </section>

    <?php elseif ($page === 'talento') : ?>
        <section class="talent-page">
            <div class="container talent-page__grid">
                <div class="talent-page__copy">
                    <h1>Alimentamos tu pasion para crecer juntos</h1>
                    <p>En Rico Alimentos, buscamos colaboradores que encarnen nuestros valores. Aquellos que demuestran una profunda pasion por el trabajo y la industria alimentaria, siempre dispuestos a ir mas alla para contribuir al bienestar de la comunidad.</p>
                </div>
                <form class="static-form talent-page__form" action="#" method="post">
                    <h2>Dejanos tu CV</h2>
                    <div class="static-form__row">
                        <input type="text" placeholder="Nombres">
                        <input type="text" placeholder="Apellidos">
                    </div>
                    <input type="email" placeholder="Correo electronico">
                    <input type="tel" placeholder="Celular">
                    <select aria-label="Area">
                        <option>Area</option>
                        <option>Operaciones</option>
                        <option>Tiendas</option>
                        <option>Logistica</option>
                        <option>Administracion</option>
                    </select>
                    <input type="file" aria-label="Adjuntar CV">
                    <label class="static-form__check"><input type="checkbox"> He leido y acepto las condiciones de privacidad y tratamiento de mis datos personales</label>
                    <button type="submit">Enviar</button>
                </form>
            </div>
        </section>

    <?php elseif ($page === 'contacto') : ?>
        <section class="contact-page">
            <div class="container contact-page__grid">
                <div class="contact-page__left">
                    <h1>Tienes alguna consulta?</h1>
                    <p>Te recomendamos completar el formulario con tus consultas. Nos pondremos en contacto contigo lo mas pronto posible.</p>
                    <h2>Tambien puedes comunicarte por:</h2>
                    <div class="contact-pills">
                        <a href="tel:080017017">080017017</a>
                        <a href="https://api.whatsapp.com/" target="_blank" rel="noopener">presiona aca</a>
                        <a href="mailto:ventas@ricoalimentos.pe">ventas@ricoalimentos.pe</a>
                    </div>
                </div>
                <form class="static-form contact-form" action="#" method="post">
                    <h2>Formulario</h2>
                    <div class="static-form__row">
                        <input type="text" placeholder="Nombres">
                        <input type="text" placeholder="Apellidos">
                    </div>
                    <input type="tel" placeholder="+51 Celular">
                    <input type="email" placeholder="Correo electronico">
                    <select aria-label="Area de consulta"><option>Area de consulta</option><option>Ventas</option><option>Talento</option><option>Productos</option></select>
                    <textarea placeholder="Consulta/Comentario"></textarea>
                    <label class="static-form__check"><input type="checkbox"> He leido y acepto las condiciones de privacidad y tratamiento de mis datos personales</label>
                    <button type="submit">Enviar</button>
                </form>
            </div>
        </section>

        <section class="contact-business">
            <div class="container">
                <h2>¿Quieres vender productos Rico Alimentos?</h2>
                <a href="mailto:ventas@ricoalimentos.pe">ventas@ricoalimentos.pe</a>
            </div>
        </section>

        <section class="contact-faq">
            <div class="container">
                <h2>Preguntas frecuentes</h2>
                <article>
                    <h3>¿Cuál es el precio de sus productos y dónde los puedo comprar?</h3>
                    <p>Compra todo lo que quieras y enterate de las promociones en nuestra <a href="https://tiendarico.com" target="_blank" rel="noopener">tienda virtual</a>.</p>
                </article>
                <article>
                    <h3>¿Cuál es el horario de atención en los locales donde venden los productos?</h3>
                    <p>De lunes a viernes el horario es de 9:00AM - 7:00PM. Sábados y domingos el horario es de 10:00AM - 4:00PM.</p>
                </article>
                <article>
                    <h3>¿Deseo realizar una compra al por mayor, cómo me contacto con el área de ventas?</h3>
                    <p>Envíanos un correo a <a href="mailto:ventas@ricoalimentos.pe">ventas@ricoalimentos.pe</a> o llámanos al 080017017.</p>
                </article>
            </div>
        </section>

    <?php else : ?>
        <?php status_header(404); ?>
        <section class="info-page info-page--light">
            <div class="container">
                <h1>Pagina no encontrada</h1>
                <p>La pagina solicitada no existe en el catalogo estatico.</p>
                <a class="btn btn--primary" href="<?php echo esc_url(home_url('/productos/')); ?>">Volver a productos</a>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
