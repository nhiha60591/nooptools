{{-- compound-interest-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mira cómo crece tu dinero</h2>
<p>Introduce un monto inicial, cuánto aportas cada mes, la tasa de interés y durante cuántos años vas a ahorrar. Verás el saldo final, qué parte son intereses y la tasa anual efectiva según la capitalización que elijas.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Introduce el <strong>Monto inicial</strong> y la <strong>Aportación mensual</strong>.</li>
    <li>Introduce la <strong>Tasa de interés anual</strong> y el número de <strong>Años</strong>.</li>
    <li>En <strong>Ajustes</strong>, elige con qué frecuencia se capitalizan los intereses.</li>
    <li>Lee el resultado. Se actualiza mientras escribes.</li>
</ol>

<h2>La fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Crecimiento mensual (g)</td><td>(1 + tasa ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Saldo final</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Tasa anual efectiva</td><td>(1 + tasa ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Intereses generados</td><td>saldo final − P − C × n</td></tr>
    </tbody>
</table>
<p>P es el monto inicial, C la aportación mensual, n el número de meses y k el número de veces al año que se capitalizan los intereses (1, 4, 12 o 365).</p>

<h2>Ejemplo práctico</h2>
<p>Si empiezas con 10.000,00 y aportas 200,00 al mes a un 7 % con capitalización mensual, tendrás 54.713,58 después de 10 años. Has puesto 34.000,00, así que 20.713,58 son intereses.</p>
<x-calculator-example :tool="$tool" />

<h2>El tiempo hace el trabajo pesado</h2>
<p>Los intereses generan más intereses, así que el crecimiento se acelera cuanto más tiempo pasa. Con las cifras anteriores, 20 años en lugar de 10 más que duplican el resultado, aunque solo aportes 24.000,00 más. Empezar pronto importa más que la frecuencia de capitalización.</p>
