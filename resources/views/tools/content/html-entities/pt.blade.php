{{-- html-entities page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mostre código e símbolos com segurança em HTML</h2>
<p>Use esta ferramenta para colocar um exemplo de código em uma postagem de blog ou para limpar textos cheios de códigos como <code>&amp;amp;</code> e <code>&amp;#39;</code>.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />

<h2>Entidades comuns</h2>
<table>
    <thead>
        <tr><th>Caractere</th><th>Entidade</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Espaço não separável</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>É preciso codificar acentos?</h2>
<p>Não em uma página normal. Se ela estiver salva em UTF-8, letras como é aparecem corretamente do jeito que são. Codifique-as apenas para sistemas antigos ou e-mails que as corrompem.</p>
