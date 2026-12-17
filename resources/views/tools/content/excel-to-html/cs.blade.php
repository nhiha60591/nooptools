{{-- excel-to-html page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převeďte buňky tabulky na HTML tabulku</h2>
<p>Zkopírujte oblast z Excelu, Google Sheets nebo Numbers a vložte ji sem. Získáte čistou HTML tabulku, kterou můžete vložit na stránku, do e-mailu nebo do CMS, a náhled, jak bude vypadat.</p>

<h2>Co s tímto převodníkem můžete dělat?</h2>
<ul>
    <li>Vložte buňky přímo z tabulky (oddělené tabulátorem) nebo použijte CSV.</li>
    <li>Použijte první řádek jako záhlaví s buňkami <code>&lt;th&gt;</code>, nebo to vypněte.</li>
    <li>Zalomení řádků uvnitř buněk zachovejte jako <code>&lt;br&gt;</code>.</li>
    <li>Bezpečný výstup: speciální znaky jsou escapovány.</li>
</ul>

<h2>Jak převést Excel na HTML</h2>
<ol>
    <li>V tabulce vyberte buňky a zkopírujte je.</li>
    <li>Vložte je do panelu Vstup.</li>
    <li>Zvolte, zda je první řádek záhlaví.</li>
    <li>Zkopírujte HTML, nebo si ho stáhněte jako soubor.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
