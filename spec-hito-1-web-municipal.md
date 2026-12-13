# Proyecto final · Web municipal de información

## 1. Cliente y necesidad

Somos el Ayuntamiento de un pueblo de unos 400 habitantes. Organizamos actividades culturales, recreativas y deportivas y queremos que los vecinos estén al tanto de las gestiones que realizamos y de las obras que se han ejecutado en el municipio. Ahora difundimos la información mediante carteles, WhatsApp y redes sociales. Como los avisos quedan repartidos entre varios canales, a algunos vecinos les cuesta enterarse de las actividades o saber si ha cambiado la hora o el lugar. Necesitamos una web que podamos actualizar nosotros mismos y que los vecinos puedan consultar desde el móvil para ver las próximas actividades, comprobar si ha habido cambios y conocer las actuaciones del Ayuntamiento.

## 2. Tipo de proyecto

El proyecto será una web de contenido municipal para un ayuntamiento ficticio. Reunirá la agenda de actividades y la información sobre las gestiones realizadas y las obras ejecutadas. El personal municipal podrá publicar y actualizar la información desde un gestor de contenidos y los vecinos podrán consultarla desde el móvil sin iniciar sesión. Desde la agenda también podrán guardar las actividades que les interesen para volver a consultarlas y compartir el enlace de cada ficha.

## 3. Tecnologías y justificación

Usaré **Astro** para construir la web pública y **WordPress** como gestor de contenidos en modo *headless*. El personal municipal publicará y actualizará la información desde WordPress. Astro consultará esos contenidos mediante la **API REST de WordPress** y los mostrará en la web municipal. Elijo esta combinación porque el Ayuntamiento necesita mantener la información al día sin editar código y los vecinos necesitan consultarla fácilmente desde el móvil.

La función de actividades guardadas se implementará en Astro con JavaScript. El navegador conservará los identificadores de las actividades mediante `localStorage`, de modo que la lista seguirá disponible al volver a abrir la web en el mismo navegador. El botón «Copiar enlace» usará JavaScript para copiar la dirección pública de la ficha al portapapeles.

Consultaré con el profesor cómo alojar WordPress para que la web pública pueda consumir sus contenidos.

## 4. Modelo de datos preliminar

| Entidad | Campos principales | Relaciones |
| --- | --- | --- |
| Actividad | Identificador de WordPress, título, descripción, fecha, hora, lugar, estado (programada, modificada o cancelada) y cartel. | Se muestra en la agenda municipal. |
| Publicación municipal | Título, descripción, fecha de publicación e imagen. | Pertenece a una categoría y aparece en actualidad municipal. |
| Categoría de publicación | Nombre. Valores iniciales: Gestión municipal y Obras ejecutadas. | Una categoría puede agrupar varias publicaciones. |

Cada actividad tendrá un cartel y cada publicación municipal tendrá una imagen. La fecha, la hora, el lugar y los cambios se mostrarán también como texto en la ficha de actividad.

## 5. Alcance

### MVP imprescindible

- Agenda pública con una ficha por actividad que muestre cartel, descripción, fecha, hora y lugar. Los cambios y las cancelaciones se indicarán de forma visible.
- Botón **Guardar actividad** en la ficha y sección **Mis actividades guardadas** para volver a consultar las fichas y quitar actividades de la lista. La lista se conservará al recargar la web y mostrará la información publicada de cada actividad.
- Botón **Copiar enlace** en cada ficha de actividad para compartir su dirección. Tras copiarla, la web mostrará la confirmación «Enlace copiado».
- Sección de actualidad con publicaciones de Gestión municipal y Obras ejecutadas. Cada publicación incluirá título, fecha, texto, imagen y categoría.
- Edición desde WordPress para publicar y actualizar ambos tipos de contenido e incorporar sus imágenes.
- Consulta desde el móvil y navegación clara entre agenda, actividades guardadas y actualidad municipal.

### Deseable

- Filtro de publicaciones por categoría.
- Galería con varias fotos por publicación para mostrar, por ejemplo, el antes y el después de una obra.

### Fuera de alcance

- Inscripciones y reservas para actividades, porque implican gestionar plazas y datos de asistentes.
- Avisos automáticos por WhatsApp o correo, porque requieren gestionar suscripciones y envíos.
- Trámites municipales en línea, porque requieren formularios, identificación y gestión de solicitudes.

## 6. Plan personal para los hitos 2, 3 y 4

| Hito | Qué tendré listo |
| --- | --- |
| 2 · Arquitectura y esqueleto | Crearé el repositorio de GitHub con la spec validada y un README inicial con los pasos para arrancar en local. Inicializaré Astro, configuraré los tipos de contenido, los campos y las categorías en WordPress y comprobaré la conexión mostrando en Astro al menos una actividad creada en WordPress. Con el alojamiento acordado con el profesor, intentaré desplegar el esqueleto. |
| 3 · MVP funcional | Tendré funcionando en local la agenda con carteles y la actualidad con imágenes de gestiones y obras. Comprobaré la consulta desde el móvil, cómo se muestran los listados vacíos y los fallos al cargar contenido, y que los cambios de horario y las cancelaciones editados en WordPress aparecen en las fichas. Probaré que una actividad guardada sigue en la lista después de recargar la web y que puedo quitarla. También comprobaré que aparece la confirmación al copiar un enlace y que, al pegarlo en otra pestaña, se abre la ficha correspondiente. Prepararé un vídeo corto o una mini-demo de 2–3 minutos. |
| 4 · Entrega y defensa | Entregaré la URL pública y el repositorio con el historial de commits, la spec final y el README completo. Verificaré en producción la consulta de actividades y obras desde el móvil y que se muestran las actualizaciones publicadas en WordPress. Mostraré cómo guardar, consultar y quitar una actividad y cómo compartir el enlace de su ficha en la demo de 10 minutos en producción y repasaré el código, las decisiones técnicas y el uso de la IA para la defensa. |

Haré commits frecuentes y actualizaré la spec con la fecha y el motivo de los recortes que acuerde con el profesor.
