{{-- html-entities page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kód és speciális karakterek biztonságos megjelenítése HTML-ben</h2>
<p>Ezzel az eszközzel kódrészletet tehet be egy blogbejegyzésbe, vagy megtisztíthatja az olyan kódokkal teli szöveget, mint a <code>&amp;amp;</code> és a <code>&amp;#39;</code>.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />

<h2>Gyakori entitások</h2>
<table>
    <thead>
        <tr><th>Karakter</th><th>Entitás</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Nem törhető szóköz</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Kell kódolni az ékezetes betűket?</h2>
<p>Normál weboldalon nem. Ha az oldalt UTF-8 kódolással menti, az olyan betűk, mint az é vagy az ő, hibátlanul megjelennek így, ahogy vannak. Csak régi rendszerek vagy olyan e-mailek esetén kódolja őket, amelyek elrontják a megjelenítésüket.</p>
