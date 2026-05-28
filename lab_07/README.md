# Práctica CMS - WordPress

## Introducción

WordPress es uno de los Sistemas de Gestión de Contenidos (CMS) más utilizados a nivel mundial debido a su facilidad de uso, amplia comunidad de desarrolladores y gran cantidad de temas y plugins disponibles. Este CMS permite crear, administrar y personalizar sitios web de manera eficiente sin necesidad de desarrollar todas las funcionalidades desde cero, convirtiéndose en una herramienta ampliamente utilizada tanto para proyectos personales como empresariales.

En la presente práctica se realizó una investigación sobre WordPress, revisando su documentación oficial y analizando sus principales características, ventajas y posibilidades de personalización. Posteriormente, se llevó a cabo su instalación y configuración en un entorno local utilizando la herramienta **Local**, la cual facilita la creación de sitios WordPress para desarrollo y pruebas sin necesidad de configurar manualmente servidores o bases de datos.

Como parte del desarrollo de la práctica, se seleccionó el sitio web de **Rico Alimentos** con el objetivo de recrear su estructura y apariencia dentro de WordPress. Para ello, se desarrolló e instaló un tema personalizado, se migró contenido representativo del sitio original y se incorporaron diversos plugins para ampliar las funcionalidades del CMS.

Finalmente, se realizaron pruebas de funcionamiento y personalización para verificar el correcto despliegue del sitio web, demostrando cómo WordPress puede utilizarse como una solución flexible y escalable para la gestión de contenidos web.

---

## Instalación y configuración de WordPress mediante Local

Para el desarrollo de esta práctica se utilizó **Local**, una herramienta que permite crear entornos de desarrollo WordPress de forma sencilla, automatizando la configuración del servidor web y la base de datos necesarios para ejecutar el CMS.

### Paso 1: Descarga e instalación de Local

En primer lugar, se accedió al sitio oficial de **Local** para descargar la aplicación correspondiente al sistema operativo utilizado. Para obtener el instalador fue necesario completar un breve formulario con información básica del usuario.

Una vez descargado el instalador, se procedió con la instalación de la aplicación.

![Descarga de Local](Fotos_README/foto1iw.png)

### Paso 2: Creación de un nuevo sitio WordPress

Después de instalar Local, se creó un nuevo sitio WordPress seleccionando la opción **Create a New Site**.

Durante este proceso se definió el nombre del proyecto y se configuraron los parámetros iniciales del entorno. Local se encargó automáticamente de crear la base de datos y configurar todos los servicios necesarios para el funcionamiento de WordPress.

![Creación del sitio WordPress](Fotos_README/foto2iw.png)

### Paso 3: Acceso al panel de administración de WordPress

Una vez finalizada la configuración del sitio, Local generó una URL local para acceder al proyecto. Para administrar el contenido y la configuración de WordPress se utilizó la ruta administrativa:

```text
http://productosrico.local/wp-admin
```

En esta pantalla se ingresan las credenciales de administrador creadas durante el proceso de configuración inicial del sitio.

A través de este panel es posible gestionar páginas, publicaciones, usuarios, temas y plugins.

![Inicio de sesión en WordPress](Fotos_README/foto4iw.png)

### Paso 4: Activación del tema personalizado

Con el objetivo de replicar la apariencia del sitio web seleccionado para la práctica, se desarrolló e instaló un tema personalizado denominado **Alimentos Rico - v2**.

Desde el panel administrativo se accedió a la sección:

```text
Appearance > Themes
```

En esta sección se verificó que el tema personalizado se encontraba correctamente instalado y activo.

La activación del tema permitió aplicar la estructura visual, estilos y componentes necesarios para recrear el diseño del sitio web original dentro de WordPress.

![Tema personalizado activo](Fotos_README/foto3iw.png)

---


Y luego agregaría una nueva sección:


## Resultado de la implementación

Después de la instalación de WordPress, la configuración del entorno local y la activación del tema personalizado, se obtuvo una versión funcional del sitio web de Rico Alimentos dentro del CMS.

La página principal replica la identidad visual del sitio original, incluyendo la barra de navegación, estructura de contenido, imágenes corporativas y estilos personalizados desarrollados para el proyecto.

![Sitio web implementado](Fotos_README/foto5iw.png)

Esta implementación permitió validar el correcto funcionamiento del tema desarrollado y demostrar cómo WordPress puede utilizarse para recrear y administrar sitios web empresariales mediante un sistema de gestión de contenidos.


## Rúbrica de evaluación

| Ítem | Descripción | Puntaje |
|-------|-------------|----------|
| CMS | Uso de un CMS para crear un sitio web | 3 |
| Tema | Instalación y configuración de un tema para apariencia | 3 |
| Contenido | Creación de contenido en el sitio web | 3 |
| Módulos | Uso de módulos para extender funcionalidades del CMS | 3 |
| Docker | Puesta en marcha en contenedores Docker | 3 |
| WhatRuns | Utiliza herramientas para comprobar tecnologías utilizadas | 2 |
| Informe | El laboratorio tiene un README.md que detalla toda la práctica | 3 |
| Prueba | Se tomaron en cuenta todas las consideraciones y recomendaciones, lo que evidencia un trabajo en equipo | -0 |
| **Total** |  | 20 |