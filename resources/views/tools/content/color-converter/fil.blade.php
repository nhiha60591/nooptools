{{-- color-converter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang mga kulay sa pagitan ng HEX, RGB, HSL at OKLCH</h2>
<p>I-paste ang kulay sa anumang karaniwang CSS format at makukuha mo ito sa lahat ng iba pa, kasama ang swatch para masuri ito. Kapaki-pakinabang kapag magkakaiba ang format ng design file, brand guide, at CSS mo.</p>

<h2>Ano ang magagawa mo gamit ang tagapagpalit ng kulay na ito?</h2>
<ul>
    <li>Maglagay ng HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL o OKLCH.</li>
    <li>Panatilihin ang transparency: ang mga kulay na may alpha, tulad ng <code>#3b82f680</code>, ay pinananatili ito sa bawat format.</li>
    <li>Kopyahin ang resulta bilang modernong CSS color syntax.</li>
</ul>

<h2>Paano i-convert ang kulay</h2>
<ol>
    <li>I-paste ang kulay sa Input pane.</li>
    <li>Suriin ang swatch, pagkatapos kopyahin ang format na kailangan mo mula sa Output pane.</li>
</ol>

<h2>Aling format ng kulay ang dapat kong gamitin?</h2>
<table>
    <thead><tr><th>Format</th><th>Angkop para sa</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Ang pinakamaikling anyo, suportado kahit saan</td></tr>
        <tr><td>RGB</td><td>Direktang pagtatrabaho sa red, green at blue channels</td></tr>
        <tr><td>HSL</td><td>Pagpapaliwanag, pagpapadilim, o pagbabawas ng saturation ng kulay nang manu-mano</td></tr>
        <tr><td>OKLCH</td><td>Mga color palette na pantay ang nakikitang hakbang ng liwanag</td></tr>
    </tbody>
</table>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
