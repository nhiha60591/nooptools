{{-- xml-formatter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatea y valida XML</h2>
<p>Convierte una sola línea de XML en un árbol con sangría ordenada. Úsalo para respuestas de API, mensajes SOAP, sitemaps, feeds RSS, layouts de Android o archivos de Maven.</p>

<h2>¿Qué puedes hacer con este formateador XML?</h2>
<ul>
    <li>Aplicar sangría a los elementos anidados con 2 espacios, 4 espacios o tabuladores.</li>
    <li>Mantener en una línea los elementos cortos, como <code>&lt;name&gt;Ada&lt;/name&gt;</code>.</li>
    <li>Conservar comentarios, secciones CDATA y la declaración XML.</li>
    <li>Comprobar que el XML esté bien formado. Los errores indican la línea y la columna.</li>
    <li>Descargar el resultado como archivo <code>.xml</code>.</li>
</ul>

<h2>Cómo formatear XML</h2>
<ol>
    <li>Pega tu XML en el panel de entrada o haz clic en Abrir archivo.</li>
    <li>Elige la sangría.</li>
    <li>Copia el XML formateado o descárgalo.</li>
</ol>

<h2>XML bien formado, en resumen</h2>
<p>Un XML bien formado tiene un único elemento raíz, cierra todas las etiquetas, las anida sin solaparlas y pone los valores de los atributos entre comillas. Dentro del texto, los caracteres <code>&lt;</code> y <code>&amp;</code> se escriben como <code>&amp;lt;</code> y <code>&amp;amp;</code>.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
