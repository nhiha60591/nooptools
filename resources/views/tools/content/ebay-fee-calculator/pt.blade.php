{{-- ebay-fee-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calcule suas taxas e seu lucro no eBay</h2>
<p>O eBay cobra uma taxa de valor final sobre o pedido inteiro, uma pequena taxa por pedido e, se você promover um anúncio, uma taxa de publicidade. Informe uma venda para ver todas as taxas e quanto sobra para você.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Preço do item</strong> e o <strong>Frete cobrado</strong> do comprador.</li>
    <li>Informe <strong>Seus custos</strong> com o item, a embalagem e o envio.</li>
    <li>Em <strong>Configurações</strong>, confira a <strong>Taxa de valor final (%)</strong> da sua categoria e defina a <strong>Taxa do anúncio promovido (%)</strong>, ou 0 se não usar anúncios.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>Taxas do eBay em resumo (EUA)</h2>
<table>
    <thead>
        <tr><th>Taxa</th><th>Percentual</th><th>Cobrada sobre</th></tr>
    </thead>
    <tbody>
        <tr><td>Taxa de valor final, maioria das categorias</td><td>13,6%</td><td>Preço do item + frete, até 7.500</td></tr>
        <tr><td>Taxa de valor final acima de 7.500</td><td>2,35%</td><td>A parte acima de 7.500</td></tr>
        <tr><td>Taxa por pedido</td><td>0,30, ou 0,40 acima de 10</td><td>Cada pedido</td></tr>
        <tr><td>Promoted Listings</td><td>Sua taxa de anúncio</td><td>Pedidos de um anúncio promovido</td></tr>
    </tbody>
</table>
<p>O eBay também cobra a taxa de valor final sobre o imposto sobre vendas, que não está incluído aqui. Lojas e vendedores com ótima reputação podem ter taxas menores.</p>

<h2>Exemplo prático</h2>
<p>Um item é vendido por 50,00 mais 10,00 de frete e custa 20,00. A taxa de valor final é 8,16 e a taxa por pedido é 0,40, o que deixa um lucro de 31,44.</p>
<x-calculator-example :tool="$tool" />

<h2>Dicas para ficar com mais de cada venda</h2>
<ul>
    <li>O eBay cobra a taxa também sobre o frete, então cobre o que o envio realmente custa.</li>
    <li>Consulte a taxa da sua categoria. Algumas são menores ou maiores que 13,6%.</li>
    <li>Teste diferentes taxas de anúncio para ver quanto de promoção você consegue pagar.</li>
</ul>
