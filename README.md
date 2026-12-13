# Web municipal

Proyecto final de la Semana 10 de CodeNode para el ayuntamiento ficticio de un pueblo de unos 400 habitantes. La web reunirá la agenda de actividades y las publicaciones sobre gestiones municipales y obras ejecutadas.

## Tecnologías

Astro servirá la web pública. WordPress permitirá al personal municipal publicar y actualizar el contenido desde su panel. Astro consultará ese contenido mediante la API REST de WordPress.

## Arranque en local

1. Abre una terminal en la carpeta `web-municipal`, donde está `package.json`.
2. Instala las dependencias con `npm install`.
3. Arranca el servidor de desarrollo con `npm run dev`.
4. Abre en el navegador la dirección que aparece junto a `Local`, normalmente `http://localhost:4321/`.

## Estado del proyecto

El esqueleto de Astro ya funciona en local. La conexión con WordPress está pendiente.

Consulta la [especificación validada](./spec-hito-1-web-municipal.md) para ver el alcance y las funcionalidades previstas, entre ellas **Guardar actividad** y **Copiar enlace**.