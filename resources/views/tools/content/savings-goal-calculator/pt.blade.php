{{-- savings-goal-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transforme uma meta em um plano mensal</h2>
<p>Seja a entrada de uma casa, um carro ou uma reserva de emergência, informe quanto você precisa, quanto já guardou, a taxa de juros e quando precisa do dinheiro. Você vê quanto deve separar por mês para chegar lá.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe sua <strong>Meta de poupança</strong> e sua <strong>Poupança atual</strong>.</li>
    <li>Informe a <strong>Taxa de juros anual</strong> que sua poupança rende. Use 0% para dinheiro parado.</li>
    <li>Informe os <strong>Anos para atingir a meta</strong>.</li>
    <li>Veja o depósito mensal. Ele é atualizado conforme você digita.</li>
</ol>

<h2>A fórmula</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Crescimento mensal (g)</td><td>1 + taxa ÷ 12</td></tr>
        <tr><td>Valor que ainda falta</td><td>meta − poupança atual × g<sup>n</sup></td></tr>
        <tr><td>Depósito mensal</td><td>valor que falta × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n é o número de meses. Sem juros, o depósito mensal é simplesmente o valor que ainda falta ÷ n.</p>

<h2>Exemplo prático</h2>
<p>Para chegar a 50.000,00 em 5 anos, com 5.000,00 já guardados a 4%, você precisa depositar 662,08 por mês. Você deposita 39.724,61 e os juros acrescentam 5.275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Faça o plano dar certo</h2>
<ul>
    <li><strong>Automatize.</strong> Programe uma transferência automática no dia do pagamento para guardar o dinheiro antes de poder gastá-lo.</li>
    <li><strong>Dê mais tempo.</strong> Um ano a mais reduz o depósito mensal e deixa os juros trabalharem mais por você.</li>
    <li><strong>Confira de novo.</strong> Quando sua taxa ou sua poupança mudarem, informe os novos números para manter o plano em dia.</li>
</ul>
