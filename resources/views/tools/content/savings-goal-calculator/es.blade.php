{{-- savings-goal-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte una meta en un plan mensual</h2>
<p>Ya sea para el depósito de una casa, un coche o un fondo de emergencia, indica cuánto necesitas, cuánto has ahorrado ya, la tasa de interés y cuándo necesitas el dinero. Verás cuánto debes apartar cada mes para lograrlo.</p>

<h2>Cómo usarla</h2>
<ol>
    <li>Introduce tu <strong>Meta de ahorro</strong> y tus <strong>Ahorros actuales</strong>.</li>
    <li>Introduce la <strong>Tasa de interés anual</strong> que generan tus ahorros. Usa 0 % si es dinero en efectivo.</li>
    <li>Introduce los <strong>Años para alcanzar la meta</strong>.</li>
    <li>Consulta el depósito mensual. Se actualiza mientras escribes.</li>
</ol>

<h2>La fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Crecimiento mensual (g)</td><td>1 + tasa ÷ 12</td></tr>
        <tr><td>Cantidad que falta</td><td>meta − ahorros actuales × g<sup>n</sup></td></tr>
        <tr><td>Depósito mensual</td><td>cantidad que falta × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n es el número de meses. Sin intereses, el depósito mensual es simplemente la cantidad que falta ÷ n.</p>

<h2>Ejemplo práctico</h2>
<p>Para alcanzar 50.000,00 en 5 años con 5.000,00 ahorrados al 4 %, necesitas depositar 662,08 al mes. Aportas 39.724,61 y los intereses suman 5.275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Cómo mantener el hábito</h2>
<ul>
    <li><strong>Automatízalo.</strong> Programa una transferencia periódica el día de cobro para ahorrar el dinero antes de poder gastarlo.</li>
    <li><strong>Dale más tiempo.</strong> Un año extra reduce el depósito mensual y deja que los intereses trabajen más por ti.</li>
    <li><strong>Revisa de nuevo.</strong> Cuando cambien tu tasa o tus ahorros, introduce los nuevos datos para mantener el plan en marcha.</li>
</ul>
