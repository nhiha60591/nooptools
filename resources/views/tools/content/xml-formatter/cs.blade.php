{{-- xml-formatter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formátování a validace XML</h2>
<p>Převeďte jeden řádek XML na přehledně odsazený strom. Použijte jej pro odpovědi API, zprávy SOAP, mapy webu (sitemaps), kanály RSS, rozvržení Androidu nebo soubory Maven.</p>

<h2>Co s tímto formátovačem XML můžete dělat?</h2>
<ul>
    <li>Odsadit vnořené elementy 2 mezerami, 4 mezerami nebo tabulátory.</li>
    <li>Ponechat krátké elementy, například <code>&lt;name&gt;Ada&lt;/name&gt;</code>, na jednom řádku.</li>
    <li>Zachovat komentáře, sekce CDATA a deklaraci XML.</li>
    <li>Ověřit, že je XML správně utvořeno. Chyby zobrazí řádek a sloupec.</li>
    <li>Stáhnout výsledek jako soubor <code>.xml</code>.</li>
</ul>

<h2>Jak formátovat XML</h2>
<ol>
    <li>Vložte své XML do panelu Vstup, nebo klikněte na Otevřít soubor.</li>
    <li>Zvolte odsazení.</li>
    <li>Zkopírujte naformátované XML, nebo jej stáhněte.</li>
</ol>

<h2>Správně utvořené XML stručně</h2>
<p>Správně utvořené XML má právě jeden kořenový element, uzavírá každou značku, vnořuje značky bez překrývání a hodnoty atributů uvádí v uvozovkách. Znaky <code>&lt;</code> a <code>&amp;</code> se v textu musí zapsat jako <code>&amp;lt;</code> a <code>&amp;amp;</code>.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
