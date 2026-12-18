{{-- ebay-fee-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Spočítejte si poplatky eBay a svůj zisk</h2>
<p>eBay účtuje poplatek z konečné hodnoty z celé objednávky, malý poplatek za objednávku a pokud inzerát propagujete, také poplatek za reklamu. Zadejte jeden prodej a uvidíte všechny poplatky i to, kolik vám zůstane.</p>

<h2>Jak kalkulačku používat</h2>
<ol>
    <li>Zadejte <strong>Cena zboží</strong> a <strong>Účtovaná doprava</strong> pro kupujícího.</li>
    <li>Zadejte <strong>Vaše náklady</strong> na zboží, obal a poštovné.</li>
    <li>V části <strong>Nastavení</strong> zkontrolujte <strong>Poplatek z konečné hodnoty (%)</strong> pro svou kategorii a nastavte <strong>Sazba propagované reklamy (%)</strong>, nebo 0, pokud reklamu nepoužíváte.</li>
    <li>Přečtěte si výsledek. Přepočítává se průběžně při psaní.</li>
</ol>

<h2>Poplatky eBay přehledně (USA)</h2>
<table>
    <thead>
        <tr><th>Poplatek</th><th>Sazba</th><th>Z čeho se účtuje</th></tr>
    </thead>
    <tbody>
        <tr><td>Poplatek z konečné hodnoty, většina kategorií</td><td>13,6 %</td><td>Cena zboží + doprava, do 7 500</td></tr>
        <tr><td>Poplatek z konečné hodnoty nad 7 500</td><td>2,35 %</td><td>Část nad 7 500</td></tr>
        <tr><td>Poplatek za objednávku</td><td>0,30, nebo 0,40 nad 10</td><td>Každá objednávka</td></tr>
        <tr><td>Promoted Listings</td><td>Vaše sazba reklamy</td><td>Objednávky z propagovaného inzerátu</td></tr>
    </tbody>
</table>
<p>eBay účtuje poplatek z konečné hodnoty také z daně z obratu, která zde není zahrnuta. Obchody a vysoce hodnocení prodejci mohou mít nižší sazby.</p>

<h2>Příklad výpočtu</h2>
<p>Zboží se prodá za 50,00 plus 10,00 za dopravu a vaše náklady jsou 20,00. Poplatek z konečné hodnoty je 8,16 a poplatek za objednávku 0,40, takže zisk je 31,44.</p>
<x-calculator-example :tool="$tool" />

<h2>Tipy, jak si z každého prodeje nechat víc</h2>
<ul>
    <li>eBay účtuje poplatek i z dopravy, proto účtujte skutečnou cenu poštovného.</li>
    <li>Zjistěte si sazbu pro svou kategorii. Některé jsou nižší nebo vyšší než 13,6 %.</li>
    <li>Vyzkoušejte různé sazby reklamy a zjistěte, kolik si můžete propagaci dovolit.</li>
</ul>
