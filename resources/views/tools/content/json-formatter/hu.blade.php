{{-- json-formatter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON formázása, ellenőrzése és tömörítése</h2>
<p>Illessze be az API-válaszból, egy naplósorból vagy egy konfigurációs fájlból származó JSON-t, és olvasható, behúzott formában kapja vissza. A formázó azt is ellenőrzi, hogy a JSON érvényes-e, és megmondja, hol szakad meg.</p>

<h2>Mire használhatja ezt a JSON formázót?</h2>
<ul>
    <li>JSON szépen formázása 2 szóközzel, 4 szóközzel vagy tabulátorral.</li>
    <li>JSON tömörítése egy sorba, hogy helyet takarítson meg a kérésekben és a tárolásnál.</li>
    <li>Objektumkulcsok ábécé szerinti rendezése, ami megkönnyíti két dokumentum összehasonlítását.</li>
    <li>Szintaktikai hibák gyors megtalálása: az üzenet megadja a probléma sorát és oszlopát.</li>
    <li>Egy <code>.json</code> fájl megnyitása a számítógépéről, és az eredmény letöltése.</li>
</ul>

<h2>JSON formázása lépésenként</h2>
<ol>
    <li>Illessze be a JSON-t a Bemenet panelbe, vagy kattintson a Fájl megnyitása gombra.</li>
    <li>Válassza a Formázás vagy a Tömörítés lehetőséget, és a kívánt behúzást.</li>
    <li>Kapcsolja be a Kulcsok rendezése opciót, ha a kulcsokat ábécé szerinti sorrendben szeretné.</li>
    <li>Másolja ki az eredményt, vagy töltse le <code>.json</code> fájlként.</li>
</ol>

<h2>Gyakori JSON-hibák</h2>
<table>
    <thead><tr><th>Hiba</th><th>Javítás</th></tr></thead>
    <tbody>
        <tr><td>Záró vessző: <code>[1, 2,]</code></td><td>Távolítsa el a vesszőt az utolsó elem után.</td></tr>
        <tr><td>Egyszeres idézőjel: <code>{'a': 1}</code></td><td>Kulcsokhoz és szövegekhez használjon dupla idézőjelet.</td></tr>
        <tr><td>Idézőjel nélküli kulcsok: <code>{a: 1}</code></td><td>Minden kulcsot tegyen dupla idézőjelbe.</td></tr>
        <tr><td>Megjegyzések: <code>// megjegyzés</code></td><td>Törölje őket. A JSON nem engedélyez megjegyzéseket.</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
