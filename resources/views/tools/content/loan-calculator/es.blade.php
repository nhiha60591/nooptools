{{-- loan-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cuánto cuesta realmente un préstamo</h2>
<p>Introduce cuánto pides prestado, el tipo de interés anual y el plazo en el que lo vas a devolver. Verás la cuota mensual, los intereses totales, el total que pagas y cuándo termina el préstamo. Añade un pago mensual adicional para ver cuánto antes terminas de pagar y cuántos intereses ahorras.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Introduce el <strong>Importe del préstamo</strong>.</li>
    <li>Introduce el <strong>Tipo de interés anual</strong> que figura en la oferta de tu préstamo.</li>
    <li>En <strong>Ajustes</strong>, elige si el plazo se expresa en años o en meses y después introduce el <strong>Plazo del préstamo</strong>.</li>
    <li>Si quieres, introduce un <strong>Pago mensual adicional</strong>.</li>
    <li>Consulta el resultado. Se actualiza mientras escribes.</li>
</ol>

<h2>La fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Tipo mensual (r)</td><td>tipo anual ÷ 12</td></tr>
        <tr><td>Cuota mensual</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Total pagado</td><td>cuota mensual × n</td></tr>
        <tr><td>Intereses totales</td><td>total pagado − P</td></tr>
    </tbody>
</table>
<p>P es el importe del préstamo y n el número de cuotas mensuales. Con pagos adicionales, el préstamo se amortiza mes a mes: los intereses de cada mes se calculan sobre el saldo pendiente y el resto de la cuota reduce ese saldo.</p>

<h2>Ejemplo práctico</h2>
<p>Un préstamo de 20.000,00 al 6,5 % anual a 5 años tiene una cuota mensual de 391,32. En 60 cuotas pagas 23.479,38, de los cuales 3.479,38 son intereses.</p>
<x-calculator-example :tool="$tool" />

<h2>Formas de pagar menos intereses</h2>
<ul>
    <li><strong>Paga una cantidad adicional cada mes.</strong> En el ejemplo anterior, 100,00 adicionales al mes terminan el préstamo 13 meses antes y ahorran 823,87 en intereses.</li>
    <li><strong>Elige un plazo más corto.</strong> La cuota mensual es más alta, pero los intereses tienen menos tiempo para acumularse.</li>
    <li><strong>Compara tipos de interés.</strong> Incluso medio punto porcentual supone una diferencia real en un préstamo grande o de larga duración.</li>
</ul>
<p>Confirma con tu entidad que los pagos adicionales se destinan al capital y que no hay comisión por amortización anticipada.</p>
