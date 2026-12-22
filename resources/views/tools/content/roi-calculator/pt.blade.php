{{-- roi-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Valeu a pena?</h2>
<p>O retorno sobre o investimento (ROI) mostra quanto um investimento rendeu em comparação com o que custou. Informe o que você aplicou e o que recebeu de volta para ver o ganho, o ROI e o múltiplo do capital. Informe também por quanto tempo manteve a aplicação para ver o ROI anualizado e poder comparar investimentos de durações diferentes.</p>

<h2>Como usar</h2>
<ol>
    <li>Informe o <strong>Valor investido</strong>, incluindo taxas.</li>
    <li>Informe o <strong>Valor recebido</strong>: o preço de venda ou o valor atual, mais os rendimentos que ele pagou.</li>
    <li>Se quiser, informe os <strong>Anos de aplicação</strong>.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>As fórmulas</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Ganho</td><td>recebido − investido</td></tr>
        <tr><td>ROI</td><td>(recebido − investido) ÷ investido</td></tr>
        <tr><td>ROI anualizado</td><td>(recebido ÷ investido)<sup>1 ÷ anos</sup> − 1</td></tr>
        <tr><td>Múltiplo do capital</td><td>recebido ÷ investido</td></tr>
    </tbody>
</table>

<h2>Exemplo prático</h2>
<p>Você investe 10.000,00 e recebe 15.000,00 de volta após 3 anos. O ganho é de 5.000,00, um ROI de 50%, o que equivale a 14,47% ao ano anualizado.</p>
<x-calculator-example :tool="$tool" />

<h2>Por que o ROI anualizado importa</h2>
<p>Um retorno de 50% parece melhor que 30%, mas não se levou dez anos em vez de dois. O ROI anualizado coloca os dois na mesma escala anual: 50% em 10 anos dá cerca de 4,1% ao ano, enquanto 30% em 2 anos dá cerca de 14% ao ano.</p>
