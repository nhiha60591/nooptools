{{-- javascript-validator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Verificar a sintaxe JavaScript</h2>
<p>Um colchete ou uma vírgula faltando pode quebrar uma página inteira. Cole um script, um trecho de código de um ticket ou um arquivo de configuração escrito em JavaScript e veja o ponto exato em que a sintaxe está errada.</p>

<h2>O que você pode fazer com ele?</h2>
<ul>
    <li>Verificar JavaScript moderno, incluindo classes, async/await, optional chaining e módulos.</li>
    <li>Detectar módulos (import/export) automaticamente ou escolher Módulo ou Script você mesmo.</li>
    <li>Ver a linha, a coluna e um indicador apontando para o erro.</li>
    <li>Ficar tranquilo: o código é apenas analisado, nunca executado.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole o JavaScript no painel Entrada ou abra um arquivo <code>.js</code>.</li>
    <li>Deixe o Tipo de código em Automático ou escolha Módulo ou Script.</li>
    <li>Corrija a linha indicada e verifique novamente.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
