{{-- compound-interest-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nézze, ahogy a pénze gyarapszik</h2>
<p>Adja meg a kezdőösszeget, a havi befizetés összegét, a kamatlábat és azt, hány évig takarékoskodik. Megtekintheti a végső egyenleget, azt, hogy ebből mennyi a kamat, valamint az Ön által választott tőkésítéshez tartozó effektív éves kamatlábat.</p>

<h2>Használat</h2>
<ol>
    <li>Adja meg a <strong>Kezdőösszeget</strong> és a <strong>Havi befizetést</strong>.</li>
    <li>Adja meg az <strong>Éves kamatlábat</strong> és az <strong>Évek</strong> számát.</li>
    <li>A <strong>Beállítások</strong> alatt válassza ki, milyen gyakran tőkésítjük a kamatot.</li>
    <li>Olvassa le az eredményt. Gépelés közben frissül.</li>
</ol>

<h2>A képlet</h2>
<table>
    <thead>
        <tr><th>Eredmény</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>Havi növekedés (g)</td><td>(1 + kamatláb ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Végső egyenleg</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Effektív éves kamatláb</td><td>(1 + kamatláb ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Megkeresett kamat</td><td>végső egyenleg − P − C × n</td></tr>
    </tbody>
</table>
<p>P a kezdőösszeg, C a havi befizetés, n a hónapok száma, k pedig az évi tőkésítések száma (1, 4, 12 vagy 365).</p>

<h2>Számítási példa</h2>
<p>Ha 10 000,00 összeggel indul, és havonta 200,00 összeget fizet be 7%-os, havi tőkésítésű kamat mellett, 10 év után 54 713,58 összege lesz. Ön 34 000,00 összeget fizetett be, tehát 20 713,58 a kamat.</p>
<x-calculator-example :tool="$tool" />

<h2>Az idő végzi a nehezebb munkát</h2>
<p>A kamat is kamatozik, ezért a növekedés annál gyorsabb, minél tovább vár. A fenti számokkal 10 helyett 20 év több mint kétszeres eredményt ad, pedig csak 24 000,00 összeggel fizet be többet. A korai kezdés fontosabb, mint a tőkésítés gyakorisága.</p>
