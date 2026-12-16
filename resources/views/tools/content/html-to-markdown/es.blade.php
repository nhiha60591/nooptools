{{-- HTML to Markdown page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte HTML en Markdown</h2>
<p>Este conversor transforma HTML en Markdown legible. Pega una página web, una plantilla de correo o una exportación de tu CMS y obtén Markdown listo para un README, un generador de sitios estáticos como Hugo o Jekyll, una wiki o un sitio de documentación.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Convertir encabezados, párrafos, negritas, cursivas, enlaces, imágenes, citas y bloques de código.</li>
    <li>Conservar listas anidadas, con viñetas o numeradas, con la sangría correcta.</li>
    <li>Elegir CommonMark o Markdown al estilo GitHub (GFM). GFM añade tablas, tachado y listas de tareas.</li>
    <li>Abrir un archivo .html de tu equipo y luego copiar el resultado o descargarlo como archivo .md.</li>
    <li>Usarlo en Windows, macOS, Linux, Android e iOS con cualquier navegador moderno.</li>
</ul>

<h2>Cómo convertir HTML a Markdown</h2>
<ol>
    <li>Pega tu HTML en el panel de entrada o haz clic en Abrir archivo para cargar un archivo .html.</li>
    <li>Elige una variante: estilo GitHub para tablas y listas de tareas, CommonMark para el estándar estricto.</li>
    <li>El Markdown aparece en el panel de salida mientras escribes.</li>
    <li>Haz clic en Copiar para copiarlo o en Descargar para guardarlo como archivo .md.</li>
</ol>

<h2>¿Cómo funciona?</h2>
<p>Tu HTML se analiza con el propio analizador HTML de tu navegador, el mismo que muestra las páginas web, así que incluso el marcado desordenado o incompleto se lee como lo leería un navegador. Los scripts, estilos y formularios se ignoran, y nunca se ejecuta ni se descarga nada.</p>
<p>La conversión se hace por completo en tu dispositivo. Tu HTML nunca se envía a nuestros servidores.</p>

<h2>Ejemplo de conversión</h2>
<x-tool-example :tool="$tool" />
