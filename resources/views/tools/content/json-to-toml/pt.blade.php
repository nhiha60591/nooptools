{{-- json-to-toml page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converter JSON para TOML</h2>
<p>Precisa de um arquivo de configuração em TOML, mas tem os dados em JSON? Cole aqui. Objetos aninhados viram tabelas TOML e listas de objetos viram arrays de tabelas.</p>

<h2>O que você pode fazer com ele?</h2>
<ul>
    <li>Transformar objetos aninhados em <code>[tables]</code>.</li>
    <li>Transformar listas de objetos em <code>[[arrays of tables]]</code>.</li>
    <li>Ignorar valores nulos, que o TOML não suporta.</li>
    <li>Baixar o resultado como um arquivo <code>.toml</code>.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole um objeto JSON no painel de entrada.</li>
    <li>Confira a saída em TOML.</li>
    <li>Copie ou baixe o resultado.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
