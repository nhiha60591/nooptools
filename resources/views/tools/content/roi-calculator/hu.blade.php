{{-- roi-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Megérte?</h2>
<p>A befektetés megtérülése (ROI) megmutatja, mennyit hozott egy befektetés a költségeihez képest. Add meg, mennyit fektettél be, és mennyit kaptál vissza, így láthatod a nyereséget, a ROI-t és a pénzszorzót. Ha megadod a tartási időt is, megkapod az évesített ROI-t, amellyel különböző hosszúságú befektetéseket is összehasonlíthatsz.</p>

<h2>Használat</h2>
<ol>
    <li>Add meg a <strong>Befektetett összeget</strong> a díjakkal együtt.</li>
    <li>Add meg a <strong>Visszakapott összeget</strong>: az eladási árat vagy a jelenlegi értéket, plusz a befektetés által fizetett hozamot.</li>
    <li>Szükség esetén add meg a <strong>Tartási időt (év)</strong>.</li>
    <li>Olvasd le az eredményt. Gépelés közben frissül.</li>
</ol>

<h2>A képletek</h2>
<table>
    <thead>
        <tr><th>Eredmény</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>Nyereség</td><td>visszakapott − befektetett</td></tr>
        <tr><td>ROI</td><td>(visszakapott − befektetett) ÷ befektetett</td></tr>
        <tr><td>Évesített ROI</td><td>(visszakapott ÷ befektetett)<sup>1 ÷ évek</sup> − 1</td></tr>
        <tr><td>Pénzszorzó</td><td>visszakapott ÷ befektetett</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<p>Befektetsz 10 000,00-t, és 3 év után 15 000,00-t kapsz vissza. A nyereség 5 000,00, vagyis 50%-os ROI, ami évesítve évi 14,47%.</p>
<x-calculator-example :tool="$tool" />

<h2>Miért fontos az évesített ROI?</h2>
<p>Az 50%-os hozam jobbnak hangzik, mint a 30%-os, de nem akkor, ha ehhez két év helyett tíz évre volt szükség. Az évesített ROI mindkettőt azonos, éves skálára hozza: 50% 10 év alatt évi kb. 4,1%, míg 30% 2 év alatt évi kb. 14%.</p>
