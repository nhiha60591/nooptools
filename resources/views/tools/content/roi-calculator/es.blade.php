{{-- roi-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>¿Ha merecido la pena?</h2>
<p>El retorno de la inversión (ROI, por sus siglas en inglés) muestra cuánto ha ganado una inversión en comparación con lo que costó. Introduce lo que pusiste y lo que recuperaste para ver la ganancia, el ROI y el múltiplo del capital. Añade cuánto tiempo la mantuviste para ver el ROI anualizado y así poder comparar inversiones de distinta duración.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Introduce el <strong>Importe invertido</strong>, incluidas las comisiones.</li>
    <li>Introduce el <strong>Importe recuperado</strong>: el precio de venta o el valor actual, más los ingresos que haya generado.</li>
    <li>Si quieres, introduce los <strong>Años de tenencia</strong>.</li>
    <li>Lee el resultado. Se actualiza mientras escribes.</li>
</ol>

<h2>Las fórmulas</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Ganancia</td><td>recuperado − invertido</td></tr>
        <tr><td>ROI</td><td>(recuperado − invertido) ÷ invertido</td></tr>
        <tr><td>ROI anualizado</td><td>(recuperado ÷ invertido)<sup>1 ÷ años</sup> − 1</td></tr>
        <tr><td>Múltiplo del capital</td><td>recuperado ÷ invertido</td></tr>
    </tbody>
</table>

<h2>Ejemplo práctico</h2>
<p>Inviertes 10.000,00 y recuperas 15.000,00 al cabo de 3 años. La ganancia es de 5.000,00, un ROI del 50 %, que equivale a un 14,47 % anual anualizado.</p>
<x-calculator-example :tool="$tool" />

<h2>Por qué importa el ROI anualizado</h2>
<p>Un rendimiento del 50 % suena mejor que uno del 30 %, pero no si ha tardado diez años en lugar de dos. El ROI anualizado pone ambos en la misma escala anual: un 50 % en 10 años es aproximadamente un 4,1 % anual, mientras que un 30 % en 2 años es aproximadamente un 14 % anual.</p>
