{{-- css-validator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Busca errores en tu CSS</h2>
<p>Un error en el nombre de una propiedad o un valor incorrecto hace que el navegador ignore esa línea sin avisar. Este validador lista cada problema con su número de línea para que lo corrijas antes de publicar.</p>

<h2>¿Qué comprueba el validador CSS?</h2>
<ul>
    <li>Propiedades desconocidas, como <code>colr</code> en lugar de <code>color</code>.</li>
    <li>Valores no válidos, como <code>width: 10 px</code> o demasiados valores en <code>margin</code>.</li>
    <li>Selectores no válidos y reglas sin selector.</li>
    <li>Llaves que faltan o sobran, y reglas @ desconocidas.</li>
    <li>CSS moderno: propiedades personalizadas, anidamiento, <code>@layer</code>, <code>@container</code> y más.</li>
</ul>

<h2>Cómo validar CSS</h2>
<ol>
    <li>Pega tu hoja de estilos en el panel de entrada o abre un archivo <code>.css</code>.</li>
    <li>Lee el informe: cada problema muestra su número de línea.</li>
    <li>Corrige las líneas en tu editor y vuelve a pegar para confirmar.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
