{{-- paypal-fee-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calcula las comisiones de PayPal en ambos sentidos</h2>
<p>Descubre cuánto se queda PayPal de un pago, o cuánto solicitar para recibir el importe completo después de comisiones.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>En <strong>Ajustes</strong>, elige un <strong>Modo</strong>: "Comisión sobre el importe" o "Importe a solicitar".</li>
    <li>Introduce el <strong>Importe del pago</strong> o el <strong>Importe que quieres recibir</strong>.</li>
    <li>Elige el <strong>Tipo de pago</strong> y activa <strong>Internacional</strong> para pagos desde otro país.</li>
    <li>Consulta la comisión y el importe que recibes o que debes solicitar.</li>
</ol>

<h2>Comisiones de PayPal de un vistazo (EE. UU.)</h2>
<table>
    <thead>
        <tr><th>Tipo de pago</th><th>Comisión</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49 % + 0,49</td></tr>
        <tr><td>Pago con tarjeta</td><td>2,99 % + 0,49</td></tr>
        <tr><td>Bienes y servicios</td><td>2,99 %</td></tr>
        <tr><td>Pagos internacionales</td><td>+1,5 %</td></tr>
    </tbody>
</table>
<p>No se incluyen las comisiones por conversión de divisas.</p>

<h2>Ejemplo práctico</h2>
<p>Un cliente paga 100,00 mediante PayPal Checkout. PayPal se queda 3,98, así que a tu cuenta llegan 96,02. Para recibir los 100,00 completos, solicita 104,12.</p>
<x-calculator-example :tool="$tool" />
