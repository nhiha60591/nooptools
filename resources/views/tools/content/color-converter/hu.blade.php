{{-- color-converter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Színek átalakítása HEX, RGB, HSL és OKLCH formátumok között</h2>
<p>Illessz be egy színt bármelyik elterjedt CSS-formátumban, és megkapod az összes többi formátumban is, színmintával aellenőrzéshez. Hasznos, ha a tervezési fájl, a márkakézikönyv és a CSS más-más formátumot használ.</p>

<h2>Mire használhatod a színkonvertert?</h2>
<ul>
    <li>Adj meg HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL vagy OKLCH értéket.</li>
    <li>Megőrzi az átlátszóságot: az alfa-csatornás színek, például a <code>#3b82f680</code>, minden formátumban megtartják azt.</li>
    <li>Az eredményt modern CSS színszintaxisban másolhatod.</li>
</ul>

<h2>Színkonvertálás lépései</h2>
<ol>
    <li>Illessz be egy színt a Bemenet panelbe.</li>
    <li>Ellenőrizd a színmintát, majd másold ki a kívánt formátumot a Kimenet panelből.</li>
</ol>

<h2>Melyik színformátumot válasszam?</h2>
<table>
    <thead><tr><th>Formátum</th><th>Mire jó</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>A legrövidebb forma, mindenhol támogatott</td></tr>
        <tr><td>RGB</td><td>A vörös, zöld és kék csatornák közvetlen kezelése</td></tr>
        <tr><td>HSL</td><td>Szín kézi világosítása, sötétítése vagy telítettségének csökkentése</td></tr>
        <tr><td>OKLCH</td><td>Színpalettáknál, ahol az egyenlő világossági lépések szemmel is egyenlőnek látszanak</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
