{{-- css-validator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zkontrolujte své CSS na chyby</h2>
<p>Překlep v názvu vlastnosti nebo chybná hodnota způsobí, že prohlížeč tento řádek tiše přeskočí. Tento validátor vypíše každý problém s číslem řádku, abyste jej mohli opravit dřív, než se dostane do produkce.</p>

<h2>Co CSS validátor kontroluje?</h2>
<ul>
    <li>Neznámé vlastnosti, například <code>colr</code> místo <code>color</code>.</li>
    <li>Neplatné hodnoty, například <code>width: 10 px</code> nebo příliš mnoho hodnot pro <code>margin</code>.</li>
    <li>Neplatné selektory a pravidla bez selektoru.</li>
    <li>Chybějící nebo přebývající složené závorky a neznámá at-pravidla.</li>
    <li>Moderní CSS: vlastní vlastnosti, vnoření, <code>@layer</code>, <code>@container</code> a další.</li>
</ul>

<h2>Jak validovat CSS</h2>
<ol>
    <li>Vložte svou tabulku stylů do panelu Vstup, nebo otevřete soubor <code>.css</code>.</li>
    <li>Přečtěte si report: každý problém má uvedené číslo řádku.</li>
    <li>Opravte řádky ve svém editoru a vložte kód znovu pro kontrolu.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
