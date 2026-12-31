{{-- vat-calculator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Añadir o quitar el IVA</h2>
<p>Crea una factura a partir de un precio sin IVA, o averigua cuánto impuesto incluye un ticket. Las mismas cuentas sirven para el GST y otros impuestos sobre las ventas que son un porcentaje del precio.</p>

<h2>Las fórmulas</h2>
<table>
    <thead>
        <tr><th>Conoces</th><th>Quieres</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Precio sin IVA</td><td>Precio con IVA</td><td>Neto × (1 + tipo ÷ 100)</td></tr>
        <tr><td>Precio con IVA</td><td>Precio sin IVA</td><td>Total ÷ (1 + tipo ÷ 100)</td></tr>
        <tr><td>Precio con IVA</td><td>IVA</td><td>Total − precio neto</td></tr>
    </tbody>
</table>

<h2>Sobre el redondeo</h2>
<p>El IVA se redondea a dos decimales. En una factura con muchas líneas, redondear cada línea puede dar un total que difiera en un céntimo o dos del que resulta de redondear una sola vez al final. Sigue la norma que se aplique en tu país.</p>
