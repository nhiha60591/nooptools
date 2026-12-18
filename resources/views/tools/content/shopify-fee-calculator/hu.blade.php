{{-- shopify-fee-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ismerd a Shopify díjait, mielőtt árat határozol meg</h2>
<p>Minden Shopify-rendelés után fizetési díjat kell fizetni, amely a csomagodtól és a fizetési szolgáltatódtól függ. Add meg egy rendelés adatait, és megmutatjuk a díjakat, a profitodat, az árrésedet és a nullszaldós árat.</p>

<h2>Használat</h2>
<ol>
    <li>Add meg a <strong>Termék árát</strong> és a vevőnek <strong>Felszámított szállítási díjat</strong>.</li>
    <li>Add meg a <strong>Költségeidet</strong> a termékre, a csomagolásra és a postaköltségre.</li>
    <li>A <strong>Beállítások</strong> alatt válaszd ki a <strong>Csomagot</strong>, a <strong>Fizetések</strong> résznél pedig azt, hogyan fizetnek a vásárlók.</li>
    <li>Olvasd le az eredményt. Gépelés közben folyamatosan frissül.</li>
</ol>

<h2>A Shopify díjai dióhéjban (USA, online rendelések)</h2>
<table>
    <thead>
        <tr><th>Csomag</th><th>Shopify Payments</th><th>Harmadik fél díja</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2,9% + 0,30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2,7% + 0,30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2,5% + 0,30</td><td>0,6%</td></tr>
    </tbody>
</table>
<p>PayPal esetén a saját 3,49% + 0,49 összegű díja hozzáadódik a harmadik fél díjához. A havi csomagdíj, az alkalmazások és a személyes értékesítés díjai nem szerepelnek benne.</p>

<h2>Példa</h2>
<p>Egy Basic csomagos, Shopify Paymentst használó bolt 40,00-ért ad el egy terméket ingyenes szállítással. A termék költsége 15,00. A kártyadíj 1,46, így a profit 23,54.</p>
<x-calculator-example :tool="$tool" />

<h2>Tippek, hogy minden eladásból többet megtarts</h2>
<ul>
    <li>A Shopify Payments használatával teljesen elkerülheted a harmadik fél díját.</li>
    <li>A magasabb csomag díjai alacsonyabbak, de csak akkor éri meg, ha az eladásaid fedezik a magasabb havi díját.</li>
    <li>Told el a havi csomagdíjat a rendeléseid számával, hogy megtudd, mennyibe kerül rendelésenként.</li>
</ul>
