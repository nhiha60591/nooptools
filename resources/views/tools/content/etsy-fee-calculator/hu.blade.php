{{-- etsy-fee-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nézd meg, mennyi marad minden Etsy-eladásból</h2>
<p>Az Etsy minden rendelésből több kisebb díjat levon, és ezek gyorsan összeadódnak. Add meg egyetlen termék adatait, és a kalkulátor megmutatja az összes díjat, a profitodat, az árrésedet és a legalacsonyabb árat, amely még fedezi a költségeidet.</p>

<h2>Hogyan használd</h2>
<ol>
    <li>Add meg a <strong>Termék árát</strong>, amelyet a vevő a termékért fizet.</li>
    <li>Add meg a vevőnek <strong>Felszámított szállítási díjat</strong>, ingyenes szállításnál pedig 0-t.</li>
    <li>Add meg a <strong>Költségeidet</strong>: anyagköltség, csomagolás és a általad fizetett postaköltség.</li>
    <li>A <strong>Beállítások</strong> alatt válaszd ki a <strong>bolt országát</strong>, és hogy az eladás <strong>Offsite Ads</strong> hirdetésből származott-e.</li>
    <li>Olvasd le a profitot, az árrést, a díjakat és a nullszaldós árat. Gépelés közben frissülnek.</li>
</ol>

<h2>Az Etsy díjai dióhéjban</h2>
<table>
    <thead>
        <tr><th>Díj</th><th>Mérték</th><th>Mire számítják</th></tr>
    </thead>
    <tbody>
        <tr><td>Listázási díj</td><td>0,20 USD</td><td>Minden eladott termék után</td></tr>
        <tr><td>Tranzakciós díj</td><td>6,5%</td><td>Termék ára + szállítás</td></tr>
        <tr><td>Fizetésfeldolgozás (USA, Kanada, Ausztrália)</td><td>3% + 0,25</td><td>Rendelés összesen</td></tr>
        <tr><td>Fizetésfeldolgozás (Egyesült Királyság)</td><td>4% + 0,20</td><td>Rendelés összesen</td></tr>
        <tr><td>Fizetésfeldolgozás (EU)</td><td>4% + 0,30</td><td>Rendelés összesen</td></tr>
        <tr><td>Offsite Ads</td><td>15%, vagy 12% az évi 10 000 USD feletti forgalmú boltoknál</td><td>Hirdetésből érkező rendelések, rendelésenként legfeljebb 100 USD</td></tr>
    </tbody>
</table>
<p>A szabályozási működési díjakat, a valutaváltást és az áfát nem tartalmazza.</p>

<h2>Számítási példa</h2>
<p>Egy amerikai bolt 25,00-ért ad el egy terméket, és 5,00 szállítási díjat számít fel. Az anyag, a csomagolás és a postaköltség 12,00-be kerül. Az Etsy díjai 3,30-at tesznek ki, ez a rendelés körülbelül 11%-a, így a profit 14,70.</p>
<x-calculator-example :tool="$tool" />

<h2>Tippek, hogy többet megtarts minden eladásból</h2>
<ul>
    <li>Az Etsy a szállítás után is felszámítja a díjait, ezért a <strong>Költségeid</strong> között add meg a tényleges postaköltséget.</li>
    <li>Az ár megállapítása előtt nézd meg az árrésedet bekapcsolt Offsite Ads mellett is.</li>
    <li>Soha ne árazz a nullszaldós ár alá, mert minden eladásnál veszteséged lesz.</li>
</ul>
