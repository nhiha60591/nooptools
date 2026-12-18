{{-- qr-code-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR-kód készítése bármilyen szövegből</h2>
<p>A QR-kód egy négyzet alakú vonalkód, amelyet a telefonok kamerája képes beolvasni. A beolvasása megnyit egy weboldalt, csatlakoztat egy Wi-Fi hálózathoz, elment egy névjegyet vagy megjelenít egy üzenetet. Írja be vagy illessze be a tartalmat, és a QR-kód azonnal megjelenik, letöltésre készen.</p>
<p>A kódok statikusak: a tartalom magában a mintázatban tárolódik. Soha nem járnak le, nincs beolvasási korlátjuk, és nem irányítják át a felhasználókat követőlinken keresztül. Minden a böngészőjében készül, így semmi, amit beír, nem kerül el a szervereinkre.</p>

<h2>Használat</h2>
<ol>
    <li>Illesszen be egy linket, vagy írja be a szöveget a bal oldalon. Wi-Fi-hez, névjegyekhez és más tartalmakhoz használja az alábbi formátumok egyikét.</li>
    <li>Válassza az <strong>SVG</strong>-t nyomtatáshoz és tervezőeszközökhöz, vagy a <strong>PNG</strong>-t dokumentumokhoz, csevegésekhez és weboldalakhoz.</li>
    <li>Állítsa be a <strong>Méretet (px)</strong> és a kód körüli <strong>Margót</strong>.</li>
    <li>Alakítsa ki a megjelenését: válassza ki a <strong>Pontok</strong>, a <strong>Sarkok</strong> és a <strong>Sarokpontok</strong> alakját, adja meg a <strong>Színt</strong> és a <strong>Háttért</strong>, és ha szeretné, adja hozzá a <strong>Logót</strong>.</li>
    <li>Kattintson a <strong>Letöltés</strong> gombra a kép mentéséhez, vagy a <strong>Másolás</strong> gombra az SVG-kód vagy a PNG adat-URL kimásolásához.</li>
    <li>Nyomtatás vagy megosztás előtt olvassa be a kódot a telefonjával.</li>
</ol>

<h2>Mit tehet egy QR-kódba?</h2>
<p>A telefonok felismerik ezeket a formátumokat, és a megfelelő műveletet kínálják fel, például a hálózathoz csatlakozást vagy a szám felhívását.</p>
<table>
    <thead>
        <tr><th>Típus</th><th>Beírandó szöveg</th></tr>
    </thead>
    <tbody>
        <tr><td>Weboldal</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi hálózat</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefonhívás</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Szöveges üzenet</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Helyszín</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Névjegykártya</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Egyszerű szöveg</td><td>Bármilyen szöveg, bármilyen nyelven</td></tr>
    </tbody>
</table>
<p>Wi-Fi esetén használja a <code>T:WPA</code> értéket WPA és WPA2 hálózatokhoz, a <code>T:WEP</code> értéket régebbi hálózatokhoz, vagy a <code>T:nopass</code> értéket nyílt hálózathoz. A hálózat nevében vagy jelszavában minden <code>;</code>, <code>,</code>, <code>:</code> és <code>\</code> karakter elé tegyen fordított törtvonalat.</p>

<h2>A QR-kód megjelenésének testreszabása</h2>
<table>
    <thead>
        <tr><th>Beállítás</th><th>Lehetőségek</th></tr>
    </thead>
    <tbody>
        <tr><td>Pontok</td><td>Négyzetes, Lekerekített (a szomszédos pontok sima alakzatokká olvadnak össze) vagy Pontok (kerek pontok)</td></tr>
        <tr><td>Sarkok</td><td>Négyzetes, Lekerekített vagy Kör a három nagy sarokbeli négyzethez</td></tr>
        <tr><td>Sarokpontok</td><td>Négyzetes, Lekerekített vagy Kör az egyes sarokbeli négyzetek belsejében lévő ponthoz</td></tr>
        <tr><td>Átlátszó háttér</td><td>Üresen hagyja a hátteret, így a kódot saját designra helyezheti</td></tr>
        <tr><td>Logó</td><td>Az eszközéről származó kép, amely középen, egy kis alapon jelenik meg; a <strong>Logó mérete (%)</strong> adja meg a szélességét</td></tr>
    </tbody>
</table>
<p>Logó hozzáadásakor a kód mindig Magas hibajavítást használ, így akkor is olvasható marad, ha a logó eltakar belőle egy részt. A logót a böngészője olvassa be, és soha nem töltődik fel sehová.</p>

<h2>Hibajavítási szintek</h2>
<p>A QR-kódok többletadatot tárolnak a helyreállításhoz, így akkor is olvashatók maradnak, ha a kód egy része megsérül vagy eltakarják. A magasabb szint ellenállóbb, de sűrűbbé teszi a kódot.</p>
<table>
    <thead>
        <tr><th>Szint</th><th>Helyreállítható</th><th>Mire ideális</th></tr>
    </thead>
    <tbody>
        <tr><td>Alacsony</td><td>Körülbelül 7%</td><td>Képernyőn megjelenített hosszú szöveg</td></tr>
        <tr><td>Közepes</td><td>Körülbelül 15%</td><td>A legtöbb felhasználás</td></tr>
        <tr><td>Negyedes</td><td>Körülbelül 25%</td><td>Nyomtatott kódok, amelyek elkophatnak</td></tr>
        <tr><td>Magas</td><td>Körülbelül 30%</td><td>Kis méretű nyomatok, érdes felületek, vagy ha logó kerül a kódra</td></tr>
    </tbody>
</table>

<h2>Tippek a mindig beolvasható kódokhoz</h2>
<ul>
    <li>Tartson erős kontrasztot: sötét kód világos háttéren. A fordított vagy halvány kódok sok telefonon nem működnek.</li>
    <li>Átlátszó háttér esetén a kódot világos, egyszínű felületre helyezze, ne fényképre vagy sötét színre.</li>
    <li>Hagyjon legalább 4 modulnyi margót a kód körül. A leolvasóknak szükségük van erre a csendes zónára a kód megtalálásához.</li>
    <li>Nyomtassa ki legalább 2 cm (0,8 hüvelyk) szélesre, és nagyobbra, ha távolról fogják beolvasni.</li>
    <li>Rövidebb tartalomból egyszerűbb kód lesz. Hosszú, követőparaméteres URL helyett használjon rövid linket.</li>
    <li>Nagy méretű nyomtatásnál használjon SVG-t, hogy az élek élesek maradjanak.</li>
</ul>
