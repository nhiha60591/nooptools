{{-- color-converter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converta cores entre HEX, RGB, HSL e OKLCH</h2>
<p>Cole uma cor em qualquer formato CSS comum e veja-a em todos os outros, com uma amostra para conferir. Útil quando o arquivo de design, o guia da marca e o seu CSS usam formatos diferentes.</p>

<h2>O que você pode fazer com este conversor de cores?</h2>
<ul>
    <li>Insira HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL ou OKLCH.</li>
    <li>Mantenha a transparência: cores com alfa, como <code>#3b82f680</code>, a mantêm em todos os formatos.</li>
    <li>Copie o resultado na sintaxe moderna de cores do CSS.</li>
</ul>

<h2>Como converter uma cor</h2>
<ol>
    <li>Cole uma cor no painel de entrada.</li>
    <li>Confira a amostra e copie o formato de que precisa no painel de saída.</li>
</ol>

<h2>Qual formato de cor devo usar?</h2>
<table>
    <thead><tr><th>Formato</th><th>Indicado para</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>A forma mais curta, compatível com tudo</td></tr>
        <tr><td>RGB</td><td>Trabalhar diretamente com os canais vermelho, verde e azul</td></tr>
        <tr><td>HSL</td><td>Deixar uma cor mais clara, mais escura ou menos saturada manualmente</td></tr>
        <tr><td>OKLCH</td><td>Paletas de cores em que passos iguais de luminosidade parecem iguais aos olhos</td></tr>
    </tbody>
</table>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
