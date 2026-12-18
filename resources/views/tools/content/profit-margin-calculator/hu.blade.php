{{-- profit-margin-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Árrés, felár és ár egy helyen</h2>
<p>Adja meg, mennyibe kerül egy termék, és mennyiért adja el, és azonnal látja a nyereséget, az árrést és a felárat. Vagy indulhat a kívánt árrésből vagy felárból, hogy megtudja a megfelelő eladási árat.</p>

<h2>Használata</h2>
<ol>
    <li>A <strong>Beállítások</strong> alatt válasszon egy <strong>Módot</strong>.</li>
    <li>Adja meg a termék <strong>költségét</strong>.</li>
    <li>A módtól függően adja meg az <strong>eladási árat</strong>, a <strong>kívánt árrést</strong> vagy a <strong>kívánt felárat</strong>.</li>
    <li>Olvassa le az eredményt. Gépelés közben frissül.</li>
</ol>

<h2>A képletek</h2>
<table>
    <thead>
        <tr><th>Eredmény</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>Nyereség</td><td>ár − költség</td></tr>
        <tr><td>Árrés</td><td>(ár − költség) ÷ ár</td></tr>
        <tr><td>Felár</td><td>(ár − költség) ÷ költség</td></tr>
        <tr><td>Ár az árrésből</td><td>költség ÷ (1 − árrés)</td></tr>
        <tr><td>Ár a felárból</td><td>költség × (1 + felár)</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<p>Egy termék költsége 40,00, eladási ára 100,00. A nyereség 60,00, ami 60%-os árrést és 150%-os felárat jelent.</p>
<x-calculator-example :tool="$tool" />

<h2>Árrés vagy felár?</h2>
<p>Ugyanarra az árra számolva az árrés mindig alacsonyabb, mint a felár. Az 50%-os felár csak 33,33%-os árrésnek felel meg, ezért mindig tisztázza, hogy az árcél melyiket jelenti.</p>
