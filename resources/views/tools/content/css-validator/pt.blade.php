{{-- css-validator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Verifique erros no seu CSS</h2>
<p>Um erro de digitação no nome de uma propriedade ou um valor errado faz o navegador ignorar essa linha sem avisar. Este validador lista cada problema com o número da linha, para você corrigir antes de ir para produção.</p>

<h2>O que o validador de CSS verifica?</h2>
<ul>
    <li>Propriedades desconhecidas, como <code>colr</code> em vez de <code>color</code>.</li>
    <li>Valores inválidos, como <code>width: 10 px</code> ou valores demais para <code>margin</code>.</li>
    <li>Seletores inválidos e regras sem seletor.</li>
    <li>Chaves faltando ou sobrando, e at-rules desconhecidas.</li>
    <li>CSS moderno: propriedades personalizadas, aninhamento, <code>@layer</code>, <code>@container</code> e mais.</li>
</ul>

<h2>Como validar CSS</h2>
<ol>
    <li>Cole sua folha de estilos no painel de entrada ou abra um arquivo <code>.css</code>.</li>
    <li>Leia o relatório: cada problema mostra o número da linha.</li>
    <li>Corrija as linhas no seu editor e cole novamente para confirmar.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
