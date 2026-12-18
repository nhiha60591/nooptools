{{-- profit-margin-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margen, recargo y precio en un solo lugar</h2>
<p>Introduce lo que te cuesta un artículo y el precio al que lo vendes para ver tu beneficio, tu margen y tu recargo. O parte de un margen o recargo objetivo para hallar el precio adecuado.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>En <strong>Ajustes</strong>, elige un <strong>Modo</strong>.</li>
    <li>Introduce el <strong>Coste</strong> del artículo.</li>
    <li>Introduce el <strong>Precio de venta</strong>, el <strong>Margen objetivo</strong> o el <strong>Recargo objetivo (markup)</strong>, según el modo.</li>
    <li>Consulta el resultado. Se actualiza mientras escribes.</li>
</ol>

<h2>Las fórmulas</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Beneficio</td><td>precio − coste</td></tr>
        <tr><td>Margen</td><td>(precio − coste) ÷ precio</td></tr>
        <tr><td>Recargo (markup)</td><td>(precio − coste) ÷ coste</td></tr>
        <tr><td>Precio a partir del margen</td><td>coste ÷ (1 − margen)</td></tr>
        <tr><td>Precio a partir del recargo</td><td>coste × (1 + recargo)</td></tr>
    </tbody>
</table>

<h2>Ejemplo práctico</h2>
<p>Un artículo cuesta 40,00 y se vende por 100,00. El beneficio es de 60,00, es decir, un margen del 60 % y un recargo del 150 %.</p>
<x-calculator-example :tool="$tool" />

<h2>¿Margen o recargo?</h2>
<p>Para un mismo precio, el margen siempre es menor que el recargo. Un recargo del 50 % equivale solo a un margen del 33,33 %, así que asegúrate de saber a cuál de los dos se refiere un precio objetivo.</p>
