{{-- mortgage-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tu cuota mensual completa de vivienda</h2>
<p>La cuota de una hipoteca es algo más que el préstamo en sí. Introduce el precio de la vivienda, la entrada, el tipo de interés y el plazo, y añade el impuesto sobre bienes inmuebles, el seguro del hogar y la cuota de comunidad (HOA) para ver lo que pagarás realmente cada mes.</p>

<h2>Cómo usarla</h2>
<ol>
    <li>Introduce el <strong>Precio de la vivienda</strong> y la <strong>Entrada</strong> como porcentaje de dicho precio.</li>
    <li>Introduce el <strong>Tipo de interés anual</strong> y el <strong>Plazo del préstamo (años)</strong>.</li>
    <li>Introduce el <strong>Impuesto sobre bienes inmuebles al año</strong> y el <strong>Seguro del hogar al año</strong>, además de la <strong>Cuota de comunidad (HOA) al mes</strong> si la hay. Déjalos en 0 para ver solo capital e intereses.</li>
    <li>Consulta el resultado. Se actualiza mientras escribes.</li>
</ol>

<h2>La fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Importe del préstamo (P)</td><td>precio de la vivienda − entrada</td></tr>
        <tr><td>Capital e intereses</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Cuota mensual</td><td>capital e intereses + (impuesto sobre bienes inmuebles + seguro) ÷ 12 + comunidad</td></tr>
        <tr><td>Intereses totales</td><td>capital e intereses × n − P</td></tr>
    </tbody>
</table>
<p>r es el tipo de interés mensual (tipo anual ÷ 12) y n el número de cuotas mensuales (años × 12).</p>

<h2>Ejemplo práctico</h2>
<p>Una vivienda de 400.000,00 con un 20 % de entrada deja un préstamo de 320.000,00. Al 6,5 % a 30 años, el capital y los intereses suman 2.022,62 al mes. Con 4.800,00 de impuesto sobre bienes inmuebles y 1.500,00 de seguro al año, la cuota completa es de 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Antes de solicitarla</h2>
<ul>
    <li><strong>PMI.</strong> Con una entrada inferior al 20 %, los prestamistas suelen añadir un seguro hipotecario privado (PMI). Suma su coste anual al campo del seguro.</li>
    <li><strong>Gastos de cierre.</strong> Los gastos de la firma suelen ser del 2 al 5 % del préstamo y no forman parte de la cuota mensual.</li>
    <li><strong>Plazo.</strong> Un préstamo a 15 años tiene una cuota más alta que uno a 30, pero muchos menos intereses en total.</li>
</ul>
