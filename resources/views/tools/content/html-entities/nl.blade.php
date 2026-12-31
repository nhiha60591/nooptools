{{-- html-entities page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Code en symbolen veilig weergeven in HTML</h2>
<p>Gebruik deze tool om een codevoorbeeld in een blogbericht te plaatsen, of om tekst vol codes zoals <code>&amp;amp;</code> en <code>&amp;#39;</code> op te schonen.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

<h2>Veelgebruikte entiteiten</h2>
<table>
    <thead>
        <tr><th>Teken</th><th>Entiteit</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Harde spatie</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Moet je accenten coderen?</h2>
<p>Op een gewone pagina niet. Als de pagina als UTF-8 is opgeslagen, worden letters zoals é gewoon correct weergegeven. Codeer ze alleen voor oude systemen of e-mails waarin ze stukgaan.</p>
