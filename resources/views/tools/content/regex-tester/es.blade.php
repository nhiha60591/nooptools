{{-- regex-tester page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Prueba un patrón antes de usarlo</h2>
<p>Escribe una expresión regular y un texto para ver al instante qué coincide. Cada coincidencia se resalta y se muestra en una lista con su posición y sus grupos.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Escribe el patrón sin barras y activa los indicadores (flags) que necesites.</li>
    <li>Pega el texto en el que buscar.</li>
    <li>Si quieres, rellena <strong>Reemplazar con</strong> para previsualizar el texto después de reemplazar.</li>
</ol>

<h2>Referencia rápida</h2>
<table>
    <thead>
        <tr><th>Patrón</th><th>Coincide con</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Un dígito</td></tr>
        <tr><td><code>\w</code></td><td>Una letra de la a a la z, un dígito o un guion bajo</td></tr>
        <tr><td><code>\s</code></td><td>Un espacio, una tabulación o un salto de línea</td></tr>
        <tr><td><code>.</code></td><td>Cualquier carácter excepto un salto de línea</td></tr>
        <tr><td><code>a*</code></td><td>Cero o más veces</td></tr>
        <tr><td><code>a+</code></td><td>Una o más veces</td></tr>
        <tr><td><code>a?</code></td><td>Cero o una vez</td></tr>
        <tr><td><code>[abc]</code></td><td>Uno de estos caracteres</td></tr>
        <tr><td><code>(abc)</code></td><td>Un grupo que puedes reutilizar como <code>$1</code></td></tr>
        <tr><td><code>^</code> y <code>$</code></td><td>El inicio y el final del texto, o de cada línea con el indicador m</td></tr>
    </tbody>
</table>
