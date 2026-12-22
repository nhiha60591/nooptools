{{-- compound-interest-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Veja seu dinheiro crescer</h2>
<p>Informe um valor inicial, quanto você aporta por mês, a taxa de juros e por quantos anos pretende poupar. Você vê o saldo final, quanto dele são juros e a taxa anual efetiva para a capitalização escolhida.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Valor inicial</strong> e o <strong>Aporte mensal</strong>.</li>
    <li>Informe a <strong>Taxa de juros anual</strong> e o número de <strong>Anos</strong>.</li>
    <li>Em <strong>Configurações</strong>, escolha a frequência da capitalização dos juros.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>A fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Crescimento mensal (g)</td><td>(1 + taxa ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Saldo final</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Taxa anual efetiva</td><td>(1 + taxa ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Juros ganhos</td><td>saldo final − P − C × n</td></tr>
    </tbody>
</table>
<p>P é o valor inicial, C o aporte mensal, n o número de meses e k o número de vezes que os juros são capitalizados por ano (1, 4, 12 ou 365).</p>

<h2>Exemplo prático</h2>
<p>Começando com 10.000,00 e aportando 200,00 por mês a 7% ao ano, capitalizados mensalmente, você tem 54.713,58 após 10 anos. Você investiu 34.000,00, então 20.713,58 são juros.</p>
<x-calculator-example :tool="$tool" />

<h2>O tempo faz o trabalho pesado</h2>
<p>Juros rendem juros, então o crescimento acelera quanto mais você espera. Com os números acima, 20 anos em vez de 10 mais que dobram o resultado, embora você aporte apenas 24.000,00 a mais. Começar cedo importa mais do que a frequência da capitalização.</p>
