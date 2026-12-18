{{-- profit-margin-calculator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margem, markup e preço em um só lugar</h2>
<p>Informe quanto um item custa para você e por quanto você o vende para ver o lucro, a margem e o markup. Ou comece por uma margem ou um markup desejado para encontrar o preço ideal.</p>

<h2>Como usar</h2>
<ol>
    <li>Em <strong>Configurações</strong>, escolha um <strong>Modo</strong>.</li>
    <li>Informe o <strong>Custo</strong> do item.</li>
    <li>Informe o <strong>Preço de venda</strong>, a <strong>Margem desejada</strong> ou o <strong>Markup desejado</strong>, dependendo do modo.</li>
    <li>Veja o resultado. Ele é atualizado conforme você digita.</li>
</ol>

<h2>As fórmulas</h2>
<table>
    <thead>
        <tr><th>Resultado</th><th>Fórmula</th></tr>
    </thead>
    <tbody>
        <tr><td>Lucro</td><td>preço − custo</td></tr>
        <tr><td>Margem</td><td>(preço − custo) ÷ preço</td></tr>
        <tr><td>Markup</td><td>(preço − custo) ÷ custo</td></tr>
        <tr><td>Preço a partir da margem</td><td>custo ÷ (1 − margem)</td></tr>
        <tr><td>Preço a partir do markup</td><td>custo × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Exemplo prático</h2>
<p>Um item custa 40,00 e é vendido por 100,00. O lucro é de 60,00, ou seja, uma margem de 60% e um markup de 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margem ou markup?</h2>
<p>Para o mesmo preço, a margem é sempre menor que o markup. Um markup de 50% equivale a uma margem de apenas 33,33%, por isso confirme a qual dos dois se refere a meta de preço.</p>
