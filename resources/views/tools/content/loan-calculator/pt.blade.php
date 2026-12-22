{{-- loan-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Quanto um empréstimo realmente custa</h2>
<p>Informe quanto você vai pegar emprestado, a taxa de juros anual e o prazo para pagar. Você vê a parcela mensal, o total de juros, o total pago e quando o empréstimo termina. Adicione um pagamento extra mensal para ver quanto tempo você economiza e quanto deixa de pagar em juros.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Valor do empréstimo</strong>.</li>
    <li>Informe a <strong>Taxa de juros anual</strong> da sua proposta de empréstimo.</li>
    <li>Em <strong>Configurações</strong>, escolha se o prazo é em anos ou meses e informe o <strong>Prazo do empréstimo</strong>.</li>
    <li>Se quiser, informe um <strong>Pagamento extra mensal</strong>.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>A fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Taxa mensal (r)</td><td>taxa anual ÷ 12</td></tr>
        <tr><td>Parcela mensal</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Total pago</td><td>parcela mensal × n</td></tr>
        <tr><td>Total de juros</td><td>total pago − P</td></tr>
    </tbody>
</table>
<p>P é o valor do empréstimo e n é o número de parcelas mensais. Com pagamentos extras, o empréstimo é quitado mês a mês: os juros de cada mês incidem sobre o saldo devedor restante, e o resto da parcela reduz o saldo.</p>

<h2>Exemplo prático</h2>
<p>Um empréstimo de 20.000,00 a 6,5% ao ano por 5 anos tem parcela mensal de 391,32. Em 60 parcelas você paga 23.479,38, dos quais 3.479,38 são juros.</p>
<x-calculator-example :tool="$tool" />

<h2>Como pagar menos juros</h2>
<ul>
    <li><strong>Pague um valor extra todo mês.</strong> No exemplo acima, 100,00 extras por mês encerram o empréstimo 13 meses antes e economizam 823,87 em juros.</li>
    <li><strong>Escolha um prazo menor.</strong> A parcela mensal é maior, mas os juros têm menos tempo para se acumular.</li>
    <li><strong>Compare taxas.</strong> Mesmo meio ponto percentual faz diferença real em um empréstimo alto ou longo.</li>
</ul>
<p>Confirme com a instituição financeira se os pagamentos extras são abatidos do principal e se não há tarifa por quitação antecipada.</p>
