Sitio web estático listo para subir.

Contenido:
- index.html: home armada en HTML/CSS responsive inspirada en el diseño.
- servicios.html / portfolio.html / equipo.html / contacto.html: páginas de apoyo con los SVG originales del diseño.
- styles.css: estilos globales.
- script.js: menú responsive.
- send.php: formulario de contacto básico vía mail() de PHP.
- assets/: imágenes y SVG del diseño original.

Para producción:
1. Subir todo el contenido al directorio público del servidor.
2. Cambiar en send.php el correo destino por el real.
3. Si el servidor no envía mails con mail(), conviene reemplazar send.php por SMTP o API.
