{{-- text-diff page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encuentra qué ha cambiado entre dos textos</h2>
<p>Compara dos versiones de un contrato, un artículo, una lista o un fragmento de código. Las líneas añadidas y eliminadas se muestran en colores, y las palabras exactas que han cambiado se resaltan.</p>

<h2>Cómo comparar dos textos</h2>
<ol>
    <li>Pega la primera versión en <strong>Texto original</strong>.</li>
    <li>Pega la segunda versión en <strong>Texto modificado</strong>.</li>
    <li>Activa <strong>Ignorar mayúsculas</strong> o <strong>Ignorar espacios</strong> para ocultar las diferencias pequeñas.</li>
    <li>Lee el resultado o descárgalo como archivo .diff.</li>
</ol>

<h2>Cómo leer el resultado</h2>
<table>
    <thead>
        <tr><th>Marca</th><th>Significado</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>La línea solo está en el texto original</td></tr>
        <tr><td><code>+</code></td><td>La línea solo está en el texto modificado</td></tr>
        <tr><td>Sin marca</td><td>La línea está en ambos</td></tr>
    </tbody>
</table>
<p>Una línea que se ha editado aparece dos veces: una como eliminada y otra como añadida. Los números de la izquierda son sus números de línea en cada texto.</p>
