{{-- html-entities page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bezpečné zobrazení kódu a symbolů v HTML</h2>
<p>Pomocí tohoto nástroje můžete vložit ukázku kódu do článku na blogu nebo vyčistit text plný kódů jako <code>&amp;amp;</code> a <code>&amp;#39;</code>.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />

<h2>Běžné entity</h2>
<table>
    <thead>
        <tr><th>Znak</th><th>Entita</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Nezlomitelná mezera</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Je potřeba kódovat diakritiku?</h2>
<p>Na běžné stránce ne. Pokud je uložená v kódování UTF-8, písmena jako á, č nebo ř se zobrazí správně i bez kódování. Kódujte je jen kvůli starším systémům nebo e-mailům, které je zkomolí.</p>
