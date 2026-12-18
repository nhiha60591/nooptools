{{-- vietnam-bank-qr-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fogadj el fizetést banki átutalással, QR-kóddal</h2>
<p>A VietQR a vietnami banki átutalások nemzeti QR-szabványa, amelyet a NAPAS működtet. A fizető fél a bankolási alkalmazásában beolvassa a kódodat, látja a bankodat, a számlaszámodat és a neved kitöltve, majd jóváhagyja az átutalást. Nincs elgépelés, és a QR-kód használata díjmentes.</p>
<p>Ez az eszköz a böngésződben készít VietQR-kódokat. A számlaszámod és az összegek soha nem kerülnek el a szervereinkre, a kódok pedig nem járnak le.</p>

<h2>Használat</h2>
<ol>
    <li>Válaszd ki a <strong>Bankot</strong>, és add meg a <strong>Számlaszámot</strong>.</li>
    <li>Válaszd ki a <strong>Típust</strong>: a <strong>Statikus</strong> lehetővé teszi, hogy a fizető fél írja be az összeget, a <strong>Dinamikus</strong> pedig már tartalmazza az összeget.</li>
    <li>Dinamikus kódhoz add meg az <strong>Összeget (VND)</strong>.</li>
    <li>Ha szeretnéd, adj meg <strong>Tranzakcióazonosítót</strong>, például rendelés- vagy számlaszámot, valamint <strong>Átutalási közleményt</strong>.</li>
    <li>Válaszd ki a <strong>Pontok</strong> és a <strong>Sarkok</strong> stílusát, a <strong>Színt</strong> és a kép <strong>Formátumát</strong>.</li>
    <li>Kattints a <strong>Letöltés</strong> gombra, majd a megosztás előtt olvasd be a kódot a saját bankolási alkalmazásoddal, és ellenőrizd az adatokat.</li>
</ol>

<h2>Statikus vagy dinamikus?</h2>
<table>
    <thead>
        <tr><th></th><th>Statikus</th><th>Dinamikus</th></tr>
    </thead>
    <tbody>
        <tr><td>Tartalma</td><td>Bank és számlaszám</td><td>Bank, számlaszám és összeg</td></tr>
        <tr><td>Összeg</td><td>A fizető fél írja be</td><td>Előre kitöltve a fizető félnek</td></tr>
        <tr><td>Legjobb erre</td><td>Üzleti pulton lévő tábla, árusítóhely vagy borravalós persely</td><td>Számlák, online rendelések, lakbér és közös számlák</td></tr>
        <tr><td>Újrahasználat</td><td>Egyszer kinyomtatod, és minden fizetéshez használod</td><td>Minden összeghez új kódot kell készíteni</td></tr>
    </tbody>
</table>
<p>Mindkét típus tartalmazhat tranzakcióazonosítót és átutalási közleményt. A tranzakcióazonosító a közlemény elejére kerül, így megjelenik a bankszámlakivonatodon, és minden fizetést hozzá tudsz rendelni a megfelelő rendeléshez.</p>

<h2>Mi van egy VietQR-kódban?</h2>
<p>A kód szöveget tárol a bankok által világszerte használt EMVCo formátumban, a következő mezőkkel:</p>
<ul>
    <li>A VietQR séma azonosítója és a bank 6 számjegyű bankazonosító száma (BIN), például <code>970436</code> a Vietcombank esetében.</li>
    <li>A számlaszámod és a számlára történő átutalás szolgáltatáskódja.</li>
    <li>A pénznem (vietnami dong) és az ország (Vietnam).</li>
    <li>Dinamikus kód esetén az összeg.</li>
    <li>A tranzakcióazonosító a hivatkozási mezőben, valamint az átutalási közlemény, ha megadod őket.</li>
    <li>Ellenőrző összeg, amelyből a bankolási alkalmazások felismerik, ha a kód megsérült vagy megváltozott.</li>
</ul>

<h2>Tippek</h2>
<ul>
    <li>Az új kódot mindig olvasd be először a saját bankolási alkalmazásoddal, és ellenőrizd a megjelenő számlatulajdonos nevét.</li>
    <li>A bankolási alkalmazásban látható számlaszámot használd, ne a kártyaszámot.</li>
    <li>Az átutalási közlemények legyenek rövidek és ékezetek nélküliek. Az ékezeteket automatikusan eltávolítjuk.</li>
    <li>Ha statikus kódot nyomtatsz pultra, legalább 3 cm széles legyen, és tartsd síkon és tisztán.</li>
</ul>
