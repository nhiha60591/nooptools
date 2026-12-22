{{-- mortgage-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Seu pagamento mensal completo da moradia</h2>
<p>A parcela de um financiamento imobiliário é mais do que o valor do empréstimo em si. Informe o valor do imóvel, a entrada, a taxa de juros e o prazo e depois adicione IPTU, seguro residencial e taxa de condomínio para ver quanto você realmente pagará por mês.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Valor do imóvel</strong> e a sua <strong>Entrada</strong> como porcentagem dele.</li>
    <li>Informe a <strong>Taxa de juros anual</strong> e o <strong>Prazo do financiamento (anos)</strong>.</li>
    <li>Informe o <strong>IPTU por ano</strong> e o <strong>Seguro residencial por ano</strong>, além de qualquer <strong>Taxa de condomínio por mês</strong>. Deixe em 0 para ver apenas amortização e juros.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>A fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Valor financiado (P)</td><td>valor do imóvel − entrada</td></tr>
        <tr><td>Amortização e juros</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Parcela mensal</td><td>amortização e juros + (IPTU + seguro) ÷ 12 + condomínio</td></tr>
        <tr><td>Total de juros</td><td>amortização e juros × n − P</td></tr>
    </tbody>
</table>
<p>r é a taxa mensal (taxa anual ÷ 12) e n é o número de parcelas mensais (anos × 12).</p>

<h2>Exemplo prático</h2>
<p>Um imóvel de 400.000,00 com 20% de entrada resulta em um financiamento de 320.000,00. A 6,5% ao ano por 30 anos, a amortização e os juros somam 2.022,62 por mês. Com 4.800,00 de IPTU e 1.500,00 de seguro por ano, a parcela completa é de 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Antes de contratar</h2>
<ul>
    <li><strong>PMI.</strong> Com menos de 20% de entrada, os credores costumam adicionar o seguro hipotecário privado (PMI). Some o custo anual dele ao campo de seguro.</li>
    <li><strong>Custos de fechamento.</strong> As taxas na assinatura costumam ficar entre 2% e 5% do financiamento e não fazem parte da parcela mensal.</li>
    <li><strong>Prazo.</strong> Um financiamento de 15 anos tem parcela maior que um de 30 anos, mas muito menos juros no total.</li>
</ul>
