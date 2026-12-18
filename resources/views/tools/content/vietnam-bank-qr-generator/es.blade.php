{{-- vietnam-bank-qr-generator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cobra por transferencia bancaria con un código QR</h2>
<p>Los bancos de Vietnam comparten un mismo estándar de código QR para las transferencias, gestionado por NAPAS, la red nacional de pagos. El pagador escanea tu código en su app bancaria, ve tu banco, tu cuenta y tu nombre ya rellenados, y confirma la transferencia. No hay errores al teclear y el código QR no tiene ningún coste.</p>
<p>Esta herramienta crea estos códigos QR de transferencia bancaria en tu navegador. Tu número de cuenta y los importes nunca se envían a nuestros servidores, y los códigos no caducan.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Elige tu <strong>Banco</strong> e introduce tu <strong>Número de cuenta</strong>.</li>
    <li>Elige el <strong>Tipo</strong>: <strong>Estático</strong> para que el pagador introduzca el importe, o <strong>Dinámico</strong> para incluirlo.</li>
    <li>Para un código dinámico, introduce el <strong>Importe (VND)</strong>.</li>
    <li>Si quieres, añade un <strong>ID de transacción</strong>, como un número de pedido o de factura, y un <strong>Concepto de la transferencia</strong>.</li>
    <li>Elige el estilo de los <strong>Puntos</strong> y de las <strong>Esquinas</strong>, el <strong>Color</strong> y el <strong>Formato</strong> de imagen.</li>
    <li>Haz clic en <strong>Descargar</strong> y escanea el código con tu propia app bancaria para comprobar los datos antes de compartirlo.</li>
</ol>

<h2>¿Estático o dinámico?</h2>
<table>
    <thead>
        <tr><th></th><th>Estático</th><th>Dinámico</th></tr>
    </thead>
    <tbody>
        <tr><td>Contiene</td><td>Banco y número de cuenta</td><td>Banco, número de cuenta e importe</td></tr>
        <tr><td>Importe</td><td>Lo escribe el pagador</td><td>Ya rellenado para el pagador</td></tr>
        <tr><td>Ideal para</td><td>Un cartel en el mostrador de una tienda, un puesto o un bote de propinas</td><td>Facturas, pedidos online, alquileres y gastos compartidos</td></tr>
        <tr><td>Reutilización</td><td>Se imprime una vez y sirve para todos los pagos</td><td>Hay que crear un código nuevo para cada importe</td></tr>
    </tbody>
</table>
<p>Ambos tipos pueden incluir un ID de transacción y un concepto de la transferencia. El ID de transacción se añade al principio del concepto, de modo que aparece en tu extracto bancario y puedes relacionar cada pago con su pedido.</p>

<h2>Qué contiene un código QR de transferencia bancaria</h2>
<p>El código guarda texto en el formato EMVCo que usan los bancos de todo el mundo, con estos campos:</p>
<ul>
    <li>El identificador del esquema NAPAS y el número de identificación bancaria (BIN) de 6 dígitos del banco, como <code>970436</code> para Vietcombank.</li>
    <li>Tu número de cuenta y el código de servicio para una transferencia a una cuenta.</li>
    <li>La moneda (dong vietnamita) y el país (Vietnam).</li>
    <li>En un código dinámico, el importe.</li>
    <li>El ID de transacción en el campo de referencia y el concepto de la transferencia, si los añades.</li>
    <li>Una suma de comprobación, para que las apps bancarias detecten si el código se ha dañado o modificado.</li>
</ul>

<h2>Consejos</h2>
<ul>
    <li>Escanea siempre un código nuevo con tu propia app bancaria antes de usarlo y comprueba el nombre de la cuenta que muestra.</li>
    <li>Usa el número de cuenta de tu app bancaria, no el número de tarjeta.</li>
    <li>Mantén los conceptos de la transferencia cortos y sin acentos. Los acentos se quitan automáticamente.</li>
    <li>Si imprimes un código estático para un mostrador, hazlo de al menos 3 cm de ancho y mantenlo plano y limpio.</li>
</ul>
