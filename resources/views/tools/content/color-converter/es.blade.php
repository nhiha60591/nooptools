{{-- color-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte colores entre HEX, RGB, HSL y OKLCH</h2>
<p>Pega un color en cualquier formato CSS habitual y obtenlo en todos los demás, con una muestra para comprobarlo. Útil cuando un archivo de diseño, una guía de marca y tu CSS usan formatos distintos.</p>

<h2>¿Qué puedes hacer con este conversor de colores?</h2>
<ul>
    <li>Introducir HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL u OKLCH.</li>
    <li>Conservar la transparencia: los colores con alfa, como <code>#3b82f680</code>, la mantienen en todos los formatos.</li>
    <li>Copiar el resultado con la sintaxis de color CSS moderna.</li>
</ul>

<h2>Cómo convertir un color</h2>
<ol>
    <li>Pega un color en el panel de entrada.</li>
    <li>Comprueba la muestra y copia el formato que necesites del panel de resultado.</li>
</ol>

<h2>¿Qué formato de color conviene usar?</h2>
<table>
    <thead><tr><th>Formato</th><th>Útil para</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>La forma más corta, compatible en todas partes</td></tr>
        <tr><td>RGB</td><td>Trabajar directamente con los canales rojo, verde y azul</td></tr>
        <tr><td>HSL</td><td>Aclarar, oscurecer o desaturar un color a mano</td></tr>
        <tr><td>OKLCH</td><td>Paletas donde los pasos de luminosidad iguales se ven iguales</td></tr>
    </tbody>
</table>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
