{{-- color-converter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod barev mezi HEX, RGB, HSL a OKLCH</h2>
<p>Vložte barvu v libovolném běžném formátu CSS a získejte ji ve všech ostatních, s ukázkou barvy pro kontrolu. Hodí se, když design, brandbook a vaše CSS používají různé formáty.</p>

<h2>Co s tímto převodníkem barev můžete dělat?</h2>
<ul>
    <li>Zadejte HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL nebo OKLCH.</li>
    <li>Zachovejte průhlednost: barvy s alfa kanálem, například <code>#3b82f680</code>, si ji ponechají v každém formátu.</li>
    <li>Zkopírujte výsledek jako moderní zápis barev v CSS.</li>
</ul>

<h2>Jak převést barvu</h2>
<ol>
    <li>Vložte barvu do panelu Vstup.</li>
    <li>Zkontrolujte ukázku barvy a poté zkopírujte potřebný formát z panelu Výstup.</li>
</ol>

<h2>Který formát barev použít?</h2>
<table>
    <thead><tr><th>Formát</th><th>Vhodný pro</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Nejkratší zápis, podporovaný všude</td></tr>
        <tr><td>RGB</td><td>Práci přímo s červeným, zeleným a modrým kanálem</td></tr>
        <tr><td>HSL</td><td>Ruční zesvětlení, ztmavení nebo snížení sytosti barvy</td></tr>
        <tr><td>OKLCH</td><td>Barevné palety, kde stejné kroky jasu vypadají pro oko stejně</td></tr>
    </tbody>
</table>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
