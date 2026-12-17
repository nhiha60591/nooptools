{{-- color-converter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera färger mellan HEX, RGB, HSL och OKLCH</h2>
<p>Klistra in en färg i valfritt vanligt CSS-format och få den i alla andra, med ett färgprov för att kontrollera den. Användbart när en designfil, en varumärkesmanual och din CSS använder olika format.</p>

<h2>Vad kan du göra med den här färgomvandlaren?</h2>
<ul>
    <li>Ange HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL eller OKLCH.</li>
    <li>Behåll transparens: färger med alfa, som <code>#3b82f680</code>, behåller den i alla format.</li>
    <li>Kopiera resultatet som modern CSS-färgsyntax.</li>
</ul>

<h2>Så här konverterar du en färg</h2>
<ol>
    <li>Klistra in en färg i fönstret Indata.</li>
    <li>Kontrollera färgprovet och kopiera sedan formatet du behöver från fönstret Utdata.</li>
</ol>

<h2>Vilket färgformat ska jag använda?</h2>
<table>
    <thead><tr><th>Format</th><th>Passar bra för</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Den kortaste formen, stöds överallt</td></tr>
        <tr><td>RGB</td><td>Att arbeta direkt med röd, grön och blå kanal</td></tr>
        <tr><td>HSL</td><td>Att göra en färg ljusare, mörkare eller mindre mättad för hand</td></tr>
        <tr><td>OKLCH</td><td>Färgpaletter där lika stora steg i ljushet ser lika ut för ögat</td></tr>
    </tbody>
</table>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
