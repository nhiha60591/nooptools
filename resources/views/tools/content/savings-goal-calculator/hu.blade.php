{{-- savings-goal-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Alakítsd a célodat havi tervvé</h2>
<p>Legyen szó lakáselőlegről, autóról vagy vészhelyzeti tartalékról, add meg, mennyi pénzre van szükséged, mennyit tettél már félre, mekkora a kamatláb, és mikorra kell az összeg. Megmutatjuk, mennyit kell havonta félretenned a cél eléréséhez.</p>

<h2>Használat</h2>
<ol>
    <li>Add meg a <strong>Megtakarítási célt</strong> és a <strong>Jelenlegi megtakarítást</strong>.</li>
    <li>Add meg az <strong>Éves kamatlábat</strong>, amelyet a megtakarításod hoz. Készpénz esetén használj 0%-ot.</li>
    <li>Add meg az <strong>Évek számát a cél eléréséig</strong>.</li>
    <li>Olvasd le a havi betétet. Gépelés közben frissül.</li>
</ol>

<h2>A képlet</h2>
<table>
    <thead>
        <tr><th>Eredmény</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>Havi növekedés (g)</td><td>1 + kamatláb ÷ 12</td></tr>
        <tr><td>Még szükséges összeg</td><td>cél − jelenlegi megtakarítás × g<sup>n</sup></td></tr>
        <tr><td>Havi betét</td><td>még szükséges összeg × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>Az n a hónapok száma. Kamat nélkül a havi betét egyszerűen a még szükséges összeg ÷ n.</p>

<h2>Számítási példa</h2>
<p>Ha 5 év alatt szeretnél elérni 50 000,00-t úgy, hogy már megtakarítottál 5 000,00-t, és a kamat 4%, havonta 662,08-t kell befizetned. Összesen 39 724,61-t fizetsz be, a kamat pedig 5 275,39-t hoz.</p>
<x-calculator-example :tool="$tool" />

<h2>Így tarthatod a tervet</h2>
<ul>
    <li><strong>Automatizáld.</strong> Állíts be állandó átutalást fizetésnapra, hogy a pénz félre legyen téve, mielőtt elkölthetnéd.</li>
    <li><strong>Adj hozzá több időt.</strong> Egy plusz év csökkenti a havi betétet, és a kamat is többet dolgozik helyetted.</li>
    <li><strong>Ellenőrizd újra.</strong> Ha változik a kamatláb vagy a megtakarításod, add meg az új értékeket, hogy a terv továbbra is pályán maradjon.</li>
</ul>
