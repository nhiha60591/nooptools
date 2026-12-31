{{-- html-entities page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Muestra código y símbolos de forma segura en HTML</h2>
<p>Usa esta herramienta para incluir un fragmento de código en una entrada de blog, o para limpiar texto lleno de códigos como <code>&amp;amp;</code> y <code>&amp;#39;</code>.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />

<h2>Entidades comunes</h2>
<table>
    <thead>
        <tr><th>Carácter</th><th>Entidad</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Espacio de no separación</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>¿Es necesario codificar las tildes?</h2>
<p>No en una página normal. Si se guarda en UTF-8, letras como é se muestran correctamente tal cual. Codifícalas solo para sistemas antiguos o correos electrónicos que las estropean.</p>
