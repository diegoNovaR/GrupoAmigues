# Rico Alimentos – WordPress Theme

Tema personalizado basado en el sitio ricoalimentos.pe.

---

## Estructura del tema

```
rico-alimentos-theme/
│
├── style.css                  ← Identificador del tema (WordPress lo requiere)
├── functions.php              ← Núcleo: CPTs, taxonomías, enqueue, AJAX helpers
├── index.php                  ← Template home: orquesta todos los módulos
├── header.php                 ← Header fijo con nav y burger mobile
├── footer.php                 ← Llama al template-part del footer
│
├── template-parts/            ← Un PHP por módulo visual
│   ├── hero/
│   │   └── hero-principal.php
│   ├── productos/
│   │   └── productos-destacados.php
│   ├── marcas/
│   │   └── marcas-carousel.php
│   ├── nosotros/
│   │   └── nosotros-banner.php
│   ├── tiendas/
│   │   └── tiendas-mapa.php
│   ├── newsletter/
│   │   └── newsletter-form.php
│   └── footer/
│       └── footer-principal.php
│
├── assets/
│   ├── css/
│   │   ├── base.css           ← Variables, reset, tipografía, botones globales
│   │   ├── layout.css         ← Header, nav, estructura de página
│   │   └── modules/           ← Un CSS por módulo (cargados por functions.php)
│   │       ├── hero.css
│   │       ├── productos.css
│   │       ├── marcas.css
│   │       ├── nosotros.css
│   │       ├── tiendas.css
│   │       ├── newsletter.css
│   │       └── footer.css
│   │
│   └── js/
│       ├── utils.js           ← debounce, throttle, ajax wrapper, IntersectionObserver
│       ├── nav.js             ← Header scroll + menú mobile
│       ├── animations.js      ← GSAP: fade-up, stagger, parallax, contadores
│       └── modules/
│           ├── hero.js        ← Animación entrada + partículas
│           ├── slider.js      ← Marcas: drag, botones, auto-scroll
│           ├── newsletter.js  ← AJAX submit + validación
│           └── tiendas.js     ← Tabs de regiones
│
└── images/                    ← Assets estáticos del tema (NO uploads de WP)
    ├── hero/                  ← hero-bg.jpg, hero-producto.png
    ├── productos/             ← placeholder.jpg y productos sin CPT
    ├── marcas/                ← logos de marcas en formato SVG/PNG
    ├── nosotros/              ← nosotros-bg.jpg
    ├── tiendas/               ← fotos de tiendas
    ├── newsletter/            ← fondo opcional newsletter
    ├── footer/                ← recursos del footer
    ├── iconos/                ← iconos SVG genéricos
    ├── logos/                 ← logo principal en variantes
    └── bg/                    ← texturas y fondos reutilizables
```

---

## Convenciones de animación (data attributes)

Los PHP marcan los elementos y el JS/GSAP los anima:

| Atributo                    | Efecto                              |
|-----------------------------|-------------------------------------|
| `data-anim="fade-up"`       | Aparece desde abajo al hacer scroll |
| `data-anim="fade-right"`    | Aparece desde la izquierda          |
| `data-anim="fade-in"`       | Aparece con opacidad                |
| `data-anim="stagger-grid"`  | Hijos aparecen en cascada           |
| `data-anim="stagger-stats"` | Stats + contadores animados         |
| `data-anim="parallax-img"`  | Parallax en background-image        |
| `data-anim-item="card"`     | Hijo de un contenedor stagger       |
| `data-anim-delay="0.2"`     | Delay adicional en segundos         |

---

## Custom Post Types

| CPT        | Slug        | Uso                              |
|------------|-------------|----------------------------------|
| `producto` | /productos/ | Catálogo de productos            |
| `marca`    | /marcas/    | Portafolio de marcas             |

### Taxonomía
- `categoria_producto` → asignada a CPT `producto`

---

## AJAX: Newsletter

- **Action:** `rico_newsletter`
- **Método:** POST a `admin-ajax.php`
- **Parámetros:** `email`, `nonce`
- **Respuesta:** `{success: true, data: {msg: '...'}}`
- Los emails se guardan en `wp_options` (clave `rico_newsletter_suscriptores`).  
  Para producción: reemplazar por Mailchimp / Brevo API.

---

## Agregar un nuevo módulo

1. Crear `template-parts/nombre-modulo/nombre-modulo.php`
2. Crear `assets/css/modules/nombre-modulo.css`
3. Crear `assets/js/modules/nombre-modulo.js` (si tiene JS)
4. Crear carpeta `images/nombre-modulo/`
5. En `functions.php`:
   - Encolar el CSS en `rico_enqueue_assets()`
   - Encolar el JS si aplica
6. En `index.php`: agregar `rico_part('nombre-modulo/nombre-modulo');`

---

## Instalación

1. Copiar esta carpeta en `wp-content/themes/rico-alimentos-theme/`
2. Activar el tema en WP Admin → Apariencia → Temas
3. Ir a WP Admin → Configuración → Permalinks → Guardar (para activar CPTs)
4. Subir logo en Apariencia → Personalizar → Identidad del sitio
5. Crear menús en Apariencia → Menús (ubicaciones: "Menú Principal", "Menú Footer")
