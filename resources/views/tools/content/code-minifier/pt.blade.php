{{-- code-minifier page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Arquivos menores, páginas mais rápidas</h2>
<p>Comentários e indentação ajudam as pessoas a ler o código, mas os navegadores não precisam deles. Removê-los deixa os arquivos menores, então há menos coisa para baixar.</p>

<h2>Como minificar código</h2>
<ol>
    <li>Escolha HTML, CSS ou JavaScript.</li>
    <li>Cole seu código ou abra um arquivo.</li>
    <li>Copie ou baixe o resultado. Os tamanhos aparecem embaixo de cada painel.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />

<h2>O que é mantido</h2>
<ul>
    <li>O texto dentro de <code>&lt;pre&gt;</code> e <code>&lt;textarea&gt;</code>, onde os espaços são visíveis</li>
    <li>Comentários de licença que começam com <code>/*!</code></li>
    <li>Estilos e scripts dentro de uma página HTML, que também são minificados</li>
</ul>
