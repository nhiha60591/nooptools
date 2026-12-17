{{-- xml-viewer page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Prohlédněte si XML jako strom</h2>
<p>Velké XML soubory, například kanály, odpovědi SOAP nebo konfigurační soubory, se čtou jako text těžko. Vložte je sem a procházejte elementy jako strom, vyhledávejte libovolnou značku, atribut nebo hodnotu a zkopírujte cestu k uzlu.</p>

<h2>Co můžete s tímto prohlížečem XML dělat?</h2>
<ul>
    <li>Otevírat a zavírat elementy nebo rozbalit a sbalit všechny najednou.</li>
    <li>Zobrazit atributy jako klíče <code>@name</code> vedle podřízených elementů.</li>
    <li>Vyhledávat značky, atributy a text. Shody jsou zvýrazněny a zobrazeny.</li>
    <li>Kliknutím na uzel zkopírovat jeho cestu, například <code>$.catalog.book[0].title</code>.</li>
    <li>Zkopírovat nebo stáhnout XML přehledně odsazené. Chyby zobrazují řádek a sloupec.</li>
</ul>

<h2>Jak zobrazit XML</h2>
<ol>
    <li>Vložte XML do panelu Vstup, nebo klikněte na Otevřít soubor.</li>
    <li>Procházejte strom vpravo a otevřete uzly, které potřebujete.</li>
    <li>Vyhledejte značku nebo hodnotu, případně kliknutím na řádek zobrazte jeho cestu.</li>
    <li>Zkopírujte nebo stáhněte formátované XML.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
