# Web municipal

Proyecto final de la Semana 10 de CodeNode para el ayuntamiento ficticio de un pueblo de unos 400 habitantes. La web reunirá la agenda de actividades y las publicaciones sobre gestiones municipales y obras ejecutadas.

## Tecnologías

Astro servirá la web pública. WordPress permitirá al personal municipal publicar y actualizar el contenido desde su panel. Astro consultará ese contenido mediante la API REST de WordPress.

## Arranque en local

1. Abre una terminal en la carpeta `web-municipal`, donde está `package.json`.
2. Instala las dependencias con `npm install`.
3. Arranca el servidor de desarrollo con `npm run dev`.
4. Abre en el navegador la dirección que aparece junto a `Local`, normalmente `http://localhost:4321/`.

## Configurar WordPress en local

1. Arranca Apache y MySQL en XAMPP.
2. Instala WordPress en `C:\xampp\htdocs\web-municipal-wp` con la base de datos `web_municipal_wp`.
3. En WordPress, ve a **Ajustes → Enlaces permanentes**, selecciona **Nombre de la entrada** y guarda.
4. Copia la carpeta `web-municipal-contenidos` del repositorio a `wp-content/plugins` y activa el plugin **Web Municipal Contenidos** en el panel de WordPress.
5. Instala y activa **Advanced Custom Fields (ACF)**. En **ACF → Herramientas**, importa `web-municipal-contenidos/acf-datos-de-la-actividad.json` desde el repositorio.
6. Crea las categorías **Gestión municipal** (`gestion-municipal`) y **Obras ejecutadas** (`obras-ejecutadas`) en **Publicaciones municipales → Categorías municipales**.
7. Publica una actividad de prueba con título, descripción, fecha, hora, lugar y estado.
8. Con Astro en marcha, abre `http://localhost:4321/agenda` y comprueba que aparece el título de la actividad.

## Estado del proyecto

Astro funciona en local y la página /agenda ya muestra los títulos de las actividades publicadas en WordPress.

Consulta la [especificación validada](./spec-hito-1-web-municipal.md) para ver el alcance y las funcionalidades previstas, entre ellas **Guardar actividad** y **Copiar enlace**.