{{-- shopify-fee-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Conheça as taxas da Shopify antes de definir um preço</h2>
<p>Todo pedido na Shopify paga uma taxa de pagamento que depende do seu plano e do seu provedor de pagamento. Informe um pedido para ver as taxas, o seu lucro, a sua margem e o seu preço de equilíbrio.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Preço do item</strong> e o <strong>Frete cobrado</strong> do cliente.</li>
    <li>Informe <strong>Seus custos</strong> com o produto, a embalagem e o envio.</li>
    <li>Em <strong>Configurações</strong>, escolha o seu <strong>Plano</strong> e a forma como os clientes pagam em <strong>Pagamentos</strong>.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>Taxas da Shopify em resumo (EUA, pedidos online)</h2>
<table>
    <thead>
        <tr><th>Plano</th><th>Shopify Payments</th><th>Taxa de terceiros</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2,9% + 0,30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2,7% + 0,30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2,5% + 0,30</td><td>0,6%</td></tr>
    </tbody>
</table>
<p>Com o PayPal, a taxa própria dele de 3,49% + 0,49 é somada à taxa de terceiros. O valor da mensalidade do plano, os aplicativos e as taxas de vendas presenciais não estão incluídos.</p>

<h2>Exemplo prático</h2>
<p>Uma loja no plano Basic com Shopify Payments vende um item por 40,00 com frete grátis. O item custa 15,00. A taxa do cartão é 1,46, o que deixa 23,54 de lucro.</p>
<x-calculator-example :tool="$tool" />

<h2>Dicas para ficar com mais de cada venda</h2>
<ul>
    <li>O Shopify Payments evita completamente a taxa de terceiros.</li>
    <li>Um plano superior tem taxas menores, mas só compensa quando suas vendas cobrem a mensalidade mais alta.</li>
    <li>Divida a mensalidade do seu plano pelo número de pedidos para ver quanto ela custa por pedido.</li>
</ul>
