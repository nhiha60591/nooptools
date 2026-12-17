{{-- toml-to-json page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converter TOML para JSON</h2>
<p>Leia uma configuração TOML a partir de um código que só entende JSON, ou inspecione um Cargo.toml ou pyproject.toml como dados simples. Cole o TOML e receba o JSON formatado.</p>

<h2>O que você pode fazer com ele?</h2>
<ul>
    <li>Converter tabelas, tabelas aninhadas e arrays de tabelas.</li>
    <li>Transformar datas e horas do TOML em strings ISO 8601.</li>
    <li>Ver os erros com a linha e a coluna.</li>
    <li>Escolher 2 espaços, 4 espaços ou tabulações para o JSON.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole o TOML no painel de entrada ou abra um arquivo <code>.toml</code>.</li>
    <li>Escolha a indentação.</li>
    <li>Copie o JSON ou faça o download.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
