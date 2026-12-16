{{-- xml-viewer page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explora XML como un árbol</h2>
<p>Los XML grandes, como feeds, respuestas SOAP o archivos de configuración, son difíciles de leer como texto. Pégalos aquí para recorrer los elementos como un árbol, buscar cualquier etiqueta, atributo o valor y copiar la ruta de un nodo.</p>

<h2>¿Qué puedes hacer con este visor XML?</h2>
<ul>
    <li>Abrir y cerrar elementos, o expandir y contraer todo a la vez.</li>
    <li>Ver los atributos como claves <code>@nombre</code> junto a los elementos hijos.</li>
    <li>Buscar etiquetas, atributos y texto. Las coincidencias se resaltan y se muestran.</li>
    <li>Hacer clic en un nodo para copiar su ruta, como <code>$.catalog.book[0].title</code>.</li>
    <li>Copiar o descargar el XML bien indentado. Los errores indican línea y columna.</li>
</ul>

<h2>Cómo ver XML</h2>
<ol>
    <li>Pega el XML en el panel de entrada o haz clic en Abrir archivo.</li>
    <li>Recorre el árbol de la derecha y abre los nodos que necesites.</li>
    <li>Busca una etiqueta o un valor, o haz clic en una fila para ver su ruta.</li>
    <li>Copia o descarga el XML formateado.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
