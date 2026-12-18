{{-- ebay-fee-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Számítsa ki az eBay díjait és a profitját</h2>
<p>Az eBay végső értékesítési díjat számol fel a teljes rendelés után, emellett egy kisebb rendelésenkénti díjat, és ha hirdeti a termékét, hirdetési díjat is. Adjon meg egy eladást, és láthatja az összes díjat, valamint azt, hogy mennyi marad Önnek.</p>

<h2>Hogyan használja</h2>
<ol>
    <li>Adja meg a <strong>Termék ára</strong> mezőben a termék árát, a <strong>Felszámolt szállítási díj</strong> mezőben pedig a vevőnek felszámolt szállítási díjat.</li>
    <li>Adja meg a <strong>Saját költségei</strong> mezőben a termék, a csomagolás és a postázás költségét.</li>
    <li>A <strong>Beállítások</strong> alatt ellenőrizze a kategóriájára vonatkozó <strong>Végső értékesítési díj (%)</strong> értékét, és állítsa be a <strong>Promoted hirdetési díj (%)</strong> értékét, vagy hirdetés nélkül 0-t.</li>
    <li>Olvassa le az eredményt. Gépelés közben frissül.</li>
</ol>

<h2>Az eBay díjai dióhéjban (USA)</h2>
<table>
    <thead>
        <tr><th>Díj</th><th>Mérték</th><th>Mire számítják</th></tr>
    </thead>
    <tbody>
        <tr><td>Végső értékesítési díj, a legtöbb kategóriában</td><td>13,6%</td><td>Termék ára + szállítás, 7500-ig</td></tr>
        <tr><td>Végső értékesítési díj 7500 felett</td><td>2,35%</td><td>A 7500 feletti rész</td></tr>
        <tr><td>Rendelésenkénti díj</td><td>0,30, vagy 0,40 10 felett</td><td>Minden rendelés</td></tr>
        <tr><td>Promoted Listings</td><td>Az Ön hirdetési díja</td><td>A promótált hirdetésből érkező rendelések</td></tr>
    </tbody>
</table>
<p>Az eBay a végső értékesítési díjat az értékesítési adó után is felszámolja, ezt itt nem vettük figyelembe. A bolttal rendelkező és a kiváló minősítésű eladók alacsonyabb díjakat kaphatnak.</p>

<h2>Számítási példa</h2>
<p>Egy termék 50,00-ért kel el, plusz 10,00 szállítási díj, a költsége pedig 20,00. A végső értékesítési díj 8,16, a rendelésenkénti díj 0,40, így a profit 31,44.</p>
<x-calculator-example :tool="$tool" />

<h2>Tippek, hogy minden eladásból többet megtarthasson</h2>
<ul>
    <li>Az eBay a szállítási díj után is felszámolja a díjat, ezért csak a postaköltség valós összegét számolja fel.</li>
    <li>Nézze meg a kategóriája díjmértékét. Néhány alacsonyabb vagy magasabb, mint 13,6%.</li>
    <li>Próbáljon ki különböző hirdetési díjakat, hogy lássa, mennyi promóciót engedhet meg magának.</li>
</ul>
