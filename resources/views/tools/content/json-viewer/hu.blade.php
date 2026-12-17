{{-- json-viewer page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Az JSON bejárása faszerkezetben</h2>
<p>A hosszú API-válaszokat és konfigurációs fájlokat nehéz nyers szövegként olvasni. Illessze be ide őket, és fastruktúraként böngésszen az adatok között: nyissa meg csak azokat a részeket, amelyek érdeklik, keressen kulcsra vagy értékre, és másolja ki bármely mező pontos elérési útvonalát.</p>

<h2>Mit tehet ezzel a JSON megjelenítővel?</h2>
<ul>
    <li>Objektumok és tömbök megnyitása és becsukása, vagy az összes elem egyszerre kibontása és összecsukása.</li>
    <li>Látható, hány elemet tartalmaz egy-egy objektum vagy tömb, például <code>{4}</code> vagy <code>[3]</code>.</li>
    <li>Kulcsok és értékek keresése. A találatok kiemelve jelennek meg, a fa pedig megnyílik, hogy megmutassa őket.</li>
    <li>Kattintson egy sorra, és megkapja az elérési útvonalát, például <code>$.employees.employee[0].firstName</code>, amelyet kódban azonnal felhasználhat.</li>
    <li>A szöveges értékekben található hivatkozásokat egyetlen kattintással megnyithatja.</li>
    <li>Másolhatja vagy letöltheti a formázott JSON-t, ha szeretné, kulcsok szerint rendezve.</li>
</ul>

<h2>JSON megtekintése</h2>
<ol>
    <li>Illessze be JSON-jét a Bemenet panelbe, vagy kattintson a Fájl megnyitása gombra.</li>
    <li>Böngésszen a jobb oldali fában. A nyilakra kattintva nyithat meg vagy csukhat be egy csomópontot.</li>
    <li>Írjon a keresőmezőbe, hogy kulcsot vagy értéket találjon.</li>
    <li>Kattintson egy sorra, majd használja a Útvonal másolása gombot, hogy átmásolja, hol található a dokumentumban.</li>
</ol>

<h2>A fa olvasása</h2>
<table>
    <thead><tr><th>Megjelenítés</th><th>Jelentés</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Objektum 3 kulccsal.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Tömb 2 elemmel. Az elemek számozása 0-tól kezdődik.</td></tr>
        <tr><td><code>"text"</code></td><td>Szöveg (string).</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Szám, logikai érték és üres érték.</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
