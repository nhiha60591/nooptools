{{-- etsy-fee-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zjistěte, kolik vám zbyde z každého prodeje na Etsy</h2>
<p>Etsy si z každé objednávky strhne několik drobných poplatků a ty se rychle sečtou. Zadejte jeden produkt a kalkulačka zobrazí všechny poplatky, váš zisk, marži i nejnižší cenu, která ještě pokryje vaše náklady.</p>

<h2>Jak kalkulačku používat</h2>
<ol>
    <li>Zadejte <strong>Cena zboží</strong>, kterou kupující za produkt zaplatí.</li>
    <li>Zadejte <strong>Účtované poštovné</strong>, které platí kupující, nebo 0, pokud posíláte zdarma.</li>
    <li>Zadejte <strong>Vaše náklady</strong>: materiál, obaly a poštovné, které platíte vy.</li>
    <li>V části <strong>Nastavení</strong> vyberte <strong>zemi obchodu</strong> a zda prodej pochází z <strong>Offsite Ads</strong>.</li>
    <li>Přečtěte si svůj zisk, marži, poplatky a bod zvratu. Hodnoty se aktualizují během psaní.</li>
</ol>

<h2>Poplatky Etsy v kostce</h2>
<table>
    <thead>
        <tr><th>Poplatek</th><th>Sazba</th><th>Účtuje se z</th></tr>
    </thead>
    <tbody>
        <tr><td>Poplatek za nabídku</td><td>0,20 USD</td><td>Každá prodaná položka</td></tr>
        <tr><td>Transakční poplatek</td><td>6,5 %</td><td>Cena zboží + poštovné</td></tr>
        <tr><td>Zpracování platby (USA, Kanada, Austrálie)</td><td>3 % + 0,25</td><td>Celkem za objednávku</td></tr>
        <tr><td>Zpracování platby (Velká Británie)</td><td>4 % + 0,20</td><td>Celkem za objednávku</td></tr>
        <tr><td>Zpracování platby (EU)</td><td>4 % + 0,30</td><td>Celkem za objednávku</td></tr>
        <tr><td>Offsite Ads</td><td>15 %, nebo 12 % pro obchody s obratem nad 10 000 USD ročně</td><td>Objednávky z reklamy, maximálně 100 za objednávku</td></tr>
    </tbody>
</table>
<p>Regulatorní provozní poplatky, převod měn a daň z prodeje nejsou zahrnuty.</p>

<h2>Příklad výpočtu</h2>
<p>Obchod v USA prodá zboží za 25,00 a za poštovné účtuje 5,00. Materiál, obal a poštovné stojí 12,00. Poplatky Etsy činí 3,30, tedy asi 11 % objednávky, takže zisk je 14,70.</p>
<x-calculator-example :tool="$tool" />

<h2>Tipy, jak si z každého prodeje nechat víc</h2>
<ul>
    <li>Etsy účtuje poplatky i z poštovného, proto do pole <strong>Vaše náklady</strong> zahrňte skutečné poštovné.</li>
    <li>Než stanovíte cenu, zkontrolujte si marži se zapnutými Offsite Ads.</li>
    <li>Nikdy neurčujte cenu pod bodem zvratu, jinak na každém prodeji prodělíte.</li>
</ul>
