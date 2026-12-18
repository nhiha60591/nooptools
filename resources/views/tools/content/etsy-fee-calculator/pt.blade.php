{{-- etsy-fee-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Veja quanto sobra de cada venda no Etsy</h2>
<p>O Etsy cobra várias taxas pequenas de cada pedido, e elas somam rápido. Informe um produto e a calculadora mostra todas as taxas, seu lucro, sua margem e o menor preço que ainda cobre seus custos.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Preço do item</strong> que o comprador paga pelo produto.</li>
    <li>Informe o <strong>Frete cobrado</strong> do comprador, ou 0 para frete grátis.</li>
    <li>Informe <strong>Seus custos</strong>: materiais, embalagem e a postagem que você paga.</li>
    <li>Em <strong>Configurações</strong>, escolha o <strong>País da loja</strong> e se a venda veio de <strong>Offsite Ads</strong>.</li>
    <li>Veja seu lucro, sua margem, as taxas e o preço de equilíbrio. Tudo é atualizado enquanto você digita.</li>
</ol>

<h2>Taxas do Etsy em resumo</h2>
<table>
    <thead>
        <tr><th>Taxa</th><th>Valor</th><th>Cobrada sobre</th></tr>
    </thead>
    <tbody>
        <tr><td>Taxa de listagem</td><td>0,20 USD</td><td>Cada item vendido</td></tr>
        <tr><td>Taxa de transação</td><td>6,5%</td><td>Preço do item + frete</td></tr>
        <tr><td>Processamento de pagamento (EUA, Canadá, Austrália)</td><td>3% + 0,25</td><td>Total do pedido</td></tr>
        <tr><td>Processamento de pagamento (Reino Unido)</td><td>4% + 0,20</td><td>Total do pedido</td></tr>
        <tr><td>Processamento de pagamento (UE)</td><td>4% + 0,30</td><td>Total do pedido</td></tr>
        <tr><td>Offsite Ads</td><td>15%, ou 12% para lojas com mais de 10.000 USD por ano</td><td>Pedidos vindos de um anúncio, até 100 por pedido</td></tr>
    </tbody>
</table>
<p>Taxas operacionais regulatórias, conversão de moeda e impostos sobre vendas não estão incluídos.</p>

<h2>Exemplo prático</h2>
<p>Uma loja dos EUA vende um item por 25,00 e cobra 5,00 de frete. Materiais, embalagem e postagem custam 12,00. As taxas do Etsy somam 3,30, cerca de 11% do pedido, o que deixa um lucro de 14,70.</p>
<x-calculator-example :tool="$tool" />

<h2>Dicas para ficar com mais de cada venda</h2>
<ul>
    <li>O Etsy cobra taxas também sobre o frete, então inclua a postagem real em <strong>Seus custos</strong>.</li>
    <li>Confira sua margem com o Offsite Ads ativado antes de definir um preço.</li>
    <li>Nunca defina um preço abaixo do preço de equilíbrio, ou todas as vendas darão prejuízo.</li>
</ul>
