{{-- json-viewer page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explora JSON como un árbol</h2>
<p>Las respuestas largas de una API y los archivos de configuración son difíciles de leer como texto. Pégalos aquí y recorre los datos como un árbol: abre solo las partes que te interesan, busca una clave o un valor y copia la ruta exacta de cualquier campo.</p>

<h2>¿Qué puedes hacer con este visor JSON?</h2>
<ul>
    <li>Abrir y cerrar objetos y arrays, o expandir y contraer todo a la vez.</li>
    <li>Ver cuántos elementos tiene cada objeto y array, como <code>{4}</code> o <code>[3]</code>.</li>
    <li>Buscar claves y valores. Las coincidencias se resaltan y el árbol se abre para mostrarlas.</li>
    <li>Hacer clic en una fila para obtener su ruta, como <code>$.employees.employee[0].firstName</code>, lista para usar en código.</li>
    <li>Abrir los enlaces de los valores de texto con un clic.</li>
    <li>Copiar o descargar el JSON formateado, con las claves ordenadas si quieres.</li>
</ul>

<h2>Cómo ver JSON</h2>
<ol>
    <li>Pega tu JSON en el panel de entrada o haz clic en Abrir archivo.</li>
    <li>Recorre el árbol de la derecha. Haz clic en las flechas para abrir o cerrar un nodo.</li>
    <li>Escribe en el cuadro de búsqueda para encontrar una clave o un valor.</li>
    <li>Haz clic en una fila y usa Copiar ruta para copiar dónde está en el documento.</li>
</ol>

<h2>Cómo leer el árbol</h2>
<table>
    <thead><tr><th>Se muestra como</th><th>Significado</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Un objeto con 3 claves.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Un array con 2 elementos. Se numeran desde 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Una cadena.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Un número, un booleano y un valor vacío.</td></tr>
    </tbody>
</table>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
