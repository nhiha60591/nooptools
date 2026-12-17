{{-- timestamp-converter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix időbélyegek átalakítása dátummá és dátumok átalakítása</h2>
<p>A Unix időbélyeg az 1970. január 1-jei 00:00 UTC óta eltelt másodperceket számolja. A naplók, adatbázisok és API-k azért használják, mert rövid, és nincs benne időzóna. Ez az eszköz az időbélyeget olvasható dátummá, a dátumot pedig vissza időbélyeggé alakítja.</p>

<h2>Mire használhatja ezt az átalakítót?</h2>
<ul>
    <li>Illesszen be Unix másodperceket, Unix milliszekundumokat vagy olyan dátumot, mint a <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Egyszerre láthatja az időt másodpercben, milliszekundumban, ISO 8601 formátumban, UTC-ben és a saját időzónájában.</li>
    <li>Láthatja, mennyi ideje történt az adott időpont, illetve mennyi van még hátra belőle.</li>
</ul>

<h2>Hogyan alakíthat át időbélyeget?</h2>
<ol>
    <li>Illesszen be egy időbélyeget vagy egy dátumot a Bemenet panelbe. A kipróbáláshoz kattintson a Minta gombra.</li>
    <li>Olvassa el a Kimenet panelben az összes formátumot, és másolja ki a szükségeset.</li>
</ol>

<h2>Időbélyeg formátumok</h2>
<table>
    <thead><tr><th>Formátum</th><th>Példa</th><th>Használják</th></tr></thead>
    <tbody>
        <tr><td>Unix másodperc (10 számjegy)</td><td><code>1767225600</code></td><td>A legtöbb adatbázis, PHP, Python, JWT</td></tr>
        <tr><td>Unix milliszekundum (13 számjegy)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API-k</td></tr>
    </tbody>
</table>
