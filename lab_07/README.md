# Laboratorio 07 - Sitio WordPress Rico Alimentos

## Resumen

Este laboratorio contiene una recreacion/mejora del sitio de Rico Alimentos usando WordPress en LocalWP. El trabajo esta enfocado en el tema activo `alimentosrico - v2`, con mejoras visuales en las secciones Inicio, Productos, Nosotros, Talento y Contacto.

## Estructura incluida

```text
lab_07/
└── Local Sites/
    └── productosrico/
        ├── app/
        │   ├── public/wp-content/themes/alimentosrico - v2/
        │   └── sql/local.sql
        └── conf/
```

No se versionan WordPress core, logs, cache, uploads vacios ni temas que no se usan. LocalWP genera WordPress core al crear el sitio.

## Tema activo

El tema activo del sitio es:

```text
app/public/wp-content/themes/alimentosrico - v2
```

Archivos principales modificados:

- `static-page.php`: paginas estaticas de Productos, Nosotros, Talento y Contacto.
- `assets/css/rico-static.css`: estilos principales del sitio recreado.
- `style.css`: version del tema.

## Como ejecutarlo con LocalWP

1. Clonar este repositorio.
2. Abrir LocalWP.
3. Crear un nuevo sitio llamado `productosrico`.
4. Detener el sitio creado.
5. Copiar el tema del repositorio:

```text
lab_07/Local Sites/productosrico/app/public/wp-content/themes/alimentosrico - v2
```

en la carpeta de temas del sitio creado por LocalWP:

```text
~/Local Sites/productosrico/app/public/wp-content/themes/
```

6. Importar la base de datos desde el repositorio:

```text
lab_07/Local Sites/productosrico/app/sql/local.sql
```

En LocalWP se puede abrir la base de datos con Adminer o usar la opcion de importacion disponible en la herramienta.

7. Verificar que el tema activo sea `Alimentos rico - v2`. La base de datos ya lo deja configurado, pero si no aparece activo se puede activar desde `Apariencia > Temas`.
8. Iniciar el sitio en LocalWP.
9. Abrir:

```text
http://productosrico.local/
```

Rutas principales:

- `http://productosrico.local/`
- `http://productosrico.local/nosotros/`
- `http://productosrico.local/productos/`
- `http://productosrico.local/productos/cerdo/`
- `http://productosrico.local/talento/`
- `http://productosrico.local/contacto/`

## Credenciales locales

El proyecto usa credenciales locales tipicas de LocalWP en `wp-config.php`:

```text
DB_NAME=local
DB_USER=root
DB_PASSWORD=root
DB_HOST=localhost
```

## Verificacion realizada

- Se probo el sitio en `http://productosrico.local/`.
- Se revisaron las secciones principales en navegador.
- Se valido sintaxis PHP con `php -l` sobre `static-page.php`.
