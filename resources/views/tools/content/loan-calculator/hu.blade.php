{{-- loan-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mennyibe kerül valójában egy hitel</h2>
<p>Add meg, mekkora összeget veszel fel, mennyi az éves kamatláb, és mennyi időd van visszafizetni. Megkapod a havi törlesztőrészletet, a teljes kamatot, az összes kifizetett összeget, és azt is, mikor ér véget a hitel. Adj meg havi extra törlesztést, hogy lásd, mennyivel hamarabb végzel, és mennyi kamatot spórolsz meg.</p>

<h2>Használat</h2>
<ol>
    <li>Add meg a <strong>Hitelösszeget</strong>.</li>
    <li>Add meg az <strong>Éves kamatlábat</strong> a hitelajánlatod alapján.</li>
    <li>A <strong>Beállítások</strong> alatt válaszd ki, hogy a futamidő években vagy hónapokban legyen megadva, majd add meg a <strong>futamidőt</strong>.</li>
    <li>Ha szeretnéd, adj meg <strong>Havi extra törlesztést</strong>.</li>
    <li>Olvasd le az eredményt. Gépelés közben frissül.</li>
</ol>

<h2>A képlet</h2>
<table>
    <thead>
        <tr><th>Eredmény</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>Havi kamatláb (r)</td><td>éves kamatláb ÷ 12</td></tr>
        <tr><td>Havi törlesztőrészlet</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Összes kifizetett összeg</td><td>havi törlesztőrészlet × n</td></tr>
        <tr><td>Teljes kamat</td><td>összes kifizetett összeg − P</td></tr>
    </tbody>
</table>
<p>P a hitelösszeg, n pedig a havi törlesztőrészletek száma. Extra törlesztés esetén a hitelt hónapról hónapra számoljuk: minden hónapban a kamatot a fennmaradó tőketartozás után számítjuk fel, a törlesztőrészlet többi része pedig csökkenti a tőketartozást.</p>

<h2>Példa</h2>
<p>Egy 20 000,00 összegű, évi 6,5%-os kamatú, 5 éves futamidejű hitel havi törlesztőrészlete 391,32. 60 részlet alatt összesen 23 479,38 összeget fizetsz ki, ebből 3 479,38 a kamat.</p>
<x-calculator-example :tool="$tool" />

<h2>Hogyan fizethetsz kevesebb kamatot</h2>
<ul>
    <li><strong>Fizess havonta extrát.</strong> A fenti példában havi 100,00 extra törlesztés 13 hónappal korábban lezárja a hitelt, és 823,87 kamatot spórol meg.</li>
    <li><strong>Válassz rövidebb futamidőt.</strong> A havi törlesztőrészlet magasabb, de a kamatnak kevesebb ideje van felhalmozódni.</li>
    <li><strong>Hasonlítsd össze a kamatlábakat.</strong> Már fél százalékpont is érezhető különbséget jelent egy nagy összegű vagy hosszú futamidejű hitelnél.</li>
</ul>
<p>Kérdezd meg a hitelezőt, hogy az extra befizetések a tőketartozást csökkentik-e, és hogy nincs-e előtörlesztési díj.</p>
