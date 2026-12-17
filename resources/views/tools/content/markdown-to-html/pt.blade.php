{{-- markdown-to-html page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converter Markdown para HTML</h2>
<p>Escreva em Markdown e obtenha um HTML limpo para colar em um CMS, em um template de e-mail ou em uma página web. Uma pré-visualização ao vivo mostra como o resultado vai ficar enquanto você digita.</p>

<h2>O que você pode fazer com este conversor?</h2>
<ul>
    <li>Converter Markdown no estilo GitHub: títulos, listas, links, imagens, tabelas, listas de tarefas e blocos de código delimitados.</li>
    <li>Ver uma pré-visualização ao vivo do HTML renderizado abaixo do editor.</li>
    <li>Abrir um arquivo <code>.md</code> e baixar o resultado como um arquivo <code>.html</code>.</li>
</ul>

<h2>Como converter Markdown para HTML</h2>
<ol>
    <li>Digite ou cole o Markdown no painel Entrada, ou clique em Abrir arquivo.</li>
    <li>Confira o resultado na Pré-visualização.</li>
    <li>Copie o HTML ou faça o download.</li>
</ol>

<h2>Guia rápido de Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Precisa do caminho inverso? Use o <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">conversor de HTML para Markdown</a>.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
