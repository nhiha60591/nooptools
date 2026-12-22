{{-- mortgage-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>A teljes havi lakhatási költséged</h2>
<p>A jelzáloghitel törlesztőrészlete több, mint maga a hitel. Add meg az ingatlan árát, az önrészt, a kamatlábat és a futamidőt, majd az ingatlanadót, a lakásbiztosítást és a közös költséget is, hogy lásd, valójában mennyit fizetsz havonta.</p>

<h2>Használata</h2>
<ol>
    <li>Add meg az <strong>Ingatlan árát</strong> és az <strong>Önrészt</strong> az ár százalékában.</li>
    <li>Add meg az <strong>Éves kamatlábat</strong> és a <strong>Futamidőt</strong> években.</li>
    <li>Add meg az éves <strong>ingatlanadót</strong> és <strong>lakásbiztosítást</strong>, valamint a havi <strong>társasház közös költségét</strong>. Ha csak a tőkét és a kamatot szeretnéd látni, hagyd őket 0-n.</li>
    <li>Olvasd le az eredményt. Gépelés közben frissül.</li>
</ol>

<h2>A képlet</h2>
<table>
    <thead>
        <tr><th>Eredmény</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>Hitelösszeg (P)</td><td>ingatlan ára − önrész</td></tr>
        <tr><td>Tőke és kamat</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Havi törlesztőrészlet</td><td>tőke és kamat + (ingatlanadó + biztosítás) ÷ 12 + közös költség</td></tr>
        <tr><td>Teljes kamat</td><td>tőke és kamat × n − P</td></tr>
    </tbody>
</table>
<p>Az r a havi kamatláb (éves kamatláb ÷ 12), az n pedig a havi törlesztőrészletek száma (évek × 12).</p>

<h2>Példa</h2>
<p>Egy 400 000,00 értékű ingatlannál 20% önrész esetén a hitelösszeg 320 000,00. 6,5%-os kamat és 30 éves futamidő mellett a tőke és kamat havonta 2022,62. Évi 4800,00 ingatlanadóval és 1500,00 biztosítással a teljes törlesztőrészlet 2547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Mielőtt hitelt igényelsz</h2>
<ul>
    <li><strong>PMI.</strong> 20%-nál kisebb önrésznél a hitelezők gyakran hitelfedezeti biztosítást (PMI) írnak elő. Add hozzá az éves költségét a biztosítás mezőhöz.</li>
    <li><strong>Szerződéskötési költségek.</strong> A szerződéskötéskor fizetendő díjak általában a hitel 2–5%-át teszik ki, és nem részei a havi törlesztőrészletnek.</li>
    <li><strong>Futamidő.</strong> A 15 éves hitel törlesztőrészlete magasabb, mint a 30 évesé, de a teljes kamat jóval alacsonyabb.</li>
</ul>
