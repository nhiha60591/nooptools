{{-- paypal-fee-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calcule as taxas do PayPal nos dois sentidos</h2>
<p>Veja quanto o PayPal retém de um pagamento ou quanto cobrar para receber o valor total depois das taxas.</p>

<h2>Como usar</h2>
<ol>
    <li>Em <strong>Configurações</strong>, escolha um <strong>Modo</strong>: "Taxa sobre o valor" ou "Valor a cobrar".</li>
    <li>Informe o <strong>Valor do pagamento</strong> ou o <strong>Valor que você quer receber</strong>.</li>
    <li>Escolha o <strong>Tipo de pagamento</strong> e ative <strong>Internacional</strong> para pagamentos vindos de outro país.</li>
    <li>Veja a taxa e o valor que você recebe ou deve cobrar.</li>
</ol>

<h2>Taxas do PayPal resumidas (EUA)</h2>
<table>
    <thead>
        <tr><th>Tipo de pagamento</th><th>Taxa</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Pagamento com cartão</td><td>2,99% + 0,49</td></tr>
        <tr><td>Bens e serviços</td><td>2,99%</td></tr>
        <tr><td>Pagamentos internacionais</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>As taxas de conversão de moeda não estão incluídas.</p>

<h2>Exemplo prático</h2>
<p>Um cliente paga 100,00 pelo PayPal Checkout. O PayPal retém 3,98, então 96,02 chegam à sua conta. Para receber os 100,00 completos, cobre 104,12.</p>
<x-calculator-example :tool="$tool" />
