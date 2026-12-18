{{-- vietqr-generator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cobra por transferencia bancaria con un código QR</h2>
<p>VietQR es el estándar nacional de códigos QR para transferencias bancarias en Vietnam, gestionado por NAPAS. Quien paga escanea tu código con su aplicación bancaria, ve tu banco, tu cuenta y tu nombre ya rellenados y confirma la transferencia. Sin errores al teclear y sin comisiones por el código QR.</p>
<p>Esta herramienta crea códigos VietQR en tu navegador. Tu número de cuenta y los importes nunca se envían a nuestros servidores, y los códigos no caducan.</p>

<h2>Cómo usarla</h2>
<ol>
    <li>Elige tu <strong>Banco</strong> e introduce tu <strong>Número de cuenta</strong>.</li>
    <li>Elige el <strong>Tipo</strong>: <strong>Estático</strong> para que quien paga introduzca el importe, o <strong>Dinámico</strong> para incluir el importe.</li>
    <li>Para un código dinámico, introduce el <strong>Importe (VND)</strong>. Si quieres, añade un <strong>Concepto de la transferencia</strong>, como un número de pedido.</li>
    <li>Elige el estilo de los <strong>Puntos</strong> y de las <strong>Esquinas</strong>, el <strong>Color</strong> y el <strong>Formato</strong> de la imagen.</li>
    <li>Haz clic en <strong>Descargar</strong> y escanea el código con tu propia aplicación bancaria para comprobar los datos antes de compartirlo.</li>
</ol>

<h2>¿Estático o dinámico?</h2>
<table>
    <thead>
        <tr><th></th><th>Estático</th><th>Dinámico</th></tr>
    </thead>
    <tbody>
        <tr><td>Contiene</td><td>Banco y número de cuenta</td><td>Banco, número de cuenta e importe</td></tr>
        <tr><td>Importe</td><td>Lo escribe quien paga</td><td>Ya rellenado para quien paga</td></tr>
        <tr><td>Ideal para</td><td>Un cartel en el mostrador de una tienda, un puesto o un bote de propinas</td><td>Facturas, pedidos online, alquileres y gastos compartidos</td></tr>
        <tr><td>Reutilización</td><td>Se imprime una vez y sirve para todos los pagos</td><td>Hay que crear un código nuevo para cada importe</td></tr>
    </tbody>
</table>
<p>Ambos tipos pueden incluir un concepto de transferencia. Indica en él un número de pedido o de factura para poder identificar cada pago en tu extracto bancario.</p>

<h2>Qué contiene un código VietQR</h2>
<p>El código guarda texto en el formato EMVCo que usan los bancos de todo el mundo, con estos campos:</p>
<ul>
    <li>El identificador del esquema VietQR y el número de identificación bancaria (BIN) de 6 dígitos del banco, como <code>970436</code> para Vietcombank.</li>
    <li>Tu número de cuenta y el código de servicio para una transferencia a una cuenta.</li>
    <li>La moneda (dong vietnamita) y el país (Vietnam).</li>
    <li>En un código dinámico, el importe; y el concepto de la transferencia, si lo añades.</li>
    <li>Una suma de comprobación, para que las aplicaciones bancarias detecten si el código se ha dañado o modificado.</li>
</ul>

<h2>Consejos</h2>
<ul>
    <li>Escanea siempre un código nuevo con tu propia aplicación bancaria y comprueba el nombre de la cuenta que muestra.</li>
    <li>Usa el número de cuenta de tu aplicación bancaria, no el número de tu tarjeta.</li>
    <li>Escribe conceptos de transferencia cortos y sin acentos. Los acentos se eliminan automáticamente.</li>
    <li>Si imprimes un código estático para un mostrador, haz que mida al menos 3 cm de ancho y mantenlo plano y limpio.</li>
</ul>
