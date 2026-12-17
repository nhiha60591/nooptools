{{-- json-viewer page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tingnan ang JSON bilang tree</h2>
<p>Mahirap basahin ang mahahabang API response at config file kapag raw text ang nakikita. I-paste mo lang dito at i-browse ang data bilang tree: buksan lamang ang mga bahaging kailangan mo, maghanap ng key o value, at kopyahin ang eksaktong path ng anumang field.</p>

<h2>Ano ang magagawa mo sa JSON viewer na ito?</h2>
<ul>
    <li>Buksan at isara ang mga object at array, o i-expand at i-collapse ang lahat nang sabay-sabay.</li>
    <li>Tingnan kung ilang item ang laman ng bawat object at array, gaya ng <code>{4}</code> o <code>[3]</code>.</li>
    <li>Maghanap ng mga key at value. Naka-highlight ang mga tugma at bubukas ang tree para ipakita ang mga ito.</li>
    <li>I-click ang isang row para makuha ang path nito, gaya ng <code>$.employees.employee[0].firstName</code>, handa nang gamitin sa code.</li>
    <li>Buksan ang mga link sa string value sa isang click lang.</li>
    <li>Kopyahin o i-download ang formatted na JSON, na may naka-sort na key kung gusto mo.</li>
</ul>

<h2>Paano tingnan ang JSON</h2>
<ol>
    <li>I-paste ang iyong JSON sa Input pane, o i-click ang Open file.</li>
    <li>I-browse ang tree sa kanan. I-click ang mga arrow para buksan o isara ang isang node.</li>
    <li>I-type sa search box ang key o value na hahanapin.</li>
    <li>I-click ang isang row at gamitin ang Copy path para kopyahin kung saan ito matatagpuan sa dokumento.</li>
</ol>

<h2>Pagbasa sa tree</h2>
<table>
    <thead><tr><th>Itsura</th><th>Kahulugan</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Isang object na may 3 key.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Isang array na may 2 item. Nagsisimula ang numbering ng item sa 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Isang string.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Isang number, isang boolean, at isang walang laman na value.</td></tr>
    </tbody>
</table>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
