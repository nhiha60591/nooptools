{{-- html-entities page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bezpieczne wyświetlanie kodu i symboli w HTML</h2>
<p>Użyj tego narzędzia, aby umieścić fragment kodu we wpisie na blogu albo oczyścić tekst pełen kodów, takich jak <code>&amp;amp;</code> i <code>&amp;#39;</code>.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

<h2>Najczęstsze encje</h2>
<table>
    <thead>
        <tr><th>Znak</th><th>Encja</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Spacja niełamliwa</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Czy trzeba kodować znaki diakrytyczne?</h2>
<p>Na zwykłej stronie nie. Jeśli plik jest zapisany w UTF-8, litery takie jak ą, ę czy é wyświetlają się poprawnie bez zmian. Koduj je tylko dla starych systemów lub wiadomości e-mail, w których się psują.</p>
