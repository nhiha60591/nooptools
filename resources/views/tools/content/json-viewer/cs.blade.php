{{-- json-viewer page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Prozkoumejte JSON jako strom</h2>
<p>Dlouhé odpovědi API a konfigurační soubory se v surovém textu špatně čtou. Vložte je sem a procházejte data jako strom: otevírejte jen části, které potřebujete, vyhledávejte klíč nebo hodnotu a kopírujte přesnou cestu k libovolnému poli.</p>

<h2>Co s tímto prohlížečem JSON můžete dělat?</h2>
<ul>
    <li>Otevírat a zavírat objekty a pole, nebo rozbalit a sbalit všechno najednou.</li>
    <li>Zjistit, kolik položek obsahuje každý objekt a pole, například <code>{4}</code> nebo <code>[3]</code>.</li>
    <li>Vyhledávat klíče a hodnoty. Shody jsou zvýrazněny a strom se otevře tak, aby je ukázal.</li>
    <li>Kliknutím na řádek získat jeho cestu, například <code>$.employees.employee[0].firstName</code>, připravenou k použití v kódu.</li>
    <li>Otevřít odkazy v textových hodnotách jedním kliknutím.</li>
    <li>Zkopírovat nebo stáhnout naformátovaný JSON, podle potřeby s seřazenými klíči.</li>
</ul>

<h2>Jak prohlížet JSON</h2>
<ol>
    <li>Vložte JSON do panelu Vstup, nebo klikněte na Otevřít soubor.</li>
    <li>Procházejte strom vpravo. Šipkami otevřete nebo zavřete uzel.</li>
    <li>Do vyhledávacího pole napište klíč nebo hodnotu, kterou hledáte.</li>
    <li>Klikněte na řádek a pomocí Kopírovat cestu zkopírujte, kde se v dokumentu nachází.</li>
</ol>

<h2>Jak číst strom</h2>
<table>
    <thead><tr><th>Zobrazeno jako</th><th>Význam</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Objekt se 3 klíči.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Pole se 2 položkami. Položky se číslují od 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Řetězec.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Číslo, logická hodnota a prázdná hodnota.</td></tr>
    </tbody>
</table>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
