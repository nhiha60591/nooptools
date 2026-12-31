{{-- html-entities page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Visa kod och symboler säkert i HTML</h2>
<p>Använd det här verktyget för att lägga in ett kodexempel i ett blogginlägg, eller för att städa upp text full av koder som <code>&amp;amp;</code> och <code>&amp;#39;</code>.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

<h2>Vanliga entiteter</h2>
<table>
    <thead>
        <tr><th>Tecken</th><th>Entitet</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Hårt mellanslag</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Behöver man koda accenttecken?</h2>
<p>Inte på en vanlig sida. Om sidan sparas som UTF-8 visas bokstäver som é korrekt precis som de är. Koda dem bara för gamla system eller e-postmeddelanden som förstör dem.</p>
