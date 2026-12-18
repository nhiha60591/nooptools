{{-- vietnam-bank-qr-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fizetés fogadása banki átutalással QR-kóddal</h2>
<p>Vietnamban a bankok egyetlen közös QR-kód szabványt használnak az átutalásokhoz, amelyet a NAPAS, az országos fizetési hálózat működtet. A fizető fél beolvassa a kódodat a bankolási alkalmazásában, látja a kitöltött bankot, számlaszámot és nevet, majd jóváhagyja az átutalást. Nincsenek elgépelések, és a QR-kód használata ingyenes.</p>
<p>Ez az eszköz közvetlenül a böngésződben készít ilyen banki átutalás QR-kódokat. A számlaszámod és az összegek soha nem kerülnek el a szervereinkre, a kódok pedig nem járnak le.</p>

<h2>Használat</h2>
<ol>
    <li>Válaszd ki a <strong>bankot</strong>, és add meg a <strong>számlaszámot</strong>.</li>
    <li>Válaszd ki a <strong>típust</strong>: <strong>Statikus</strong>, ha a fizető fél írja be az összeget, vagy <strong>Dinamikus</strong>, ha az összeg is szerepeljen a kódban.</li>
    <li>Dinamikus kódhoz add meg az <strong>összeget (VND)</strong>.</li>
    <li>Igény szerint adj meg egy <strong>tranzakcióazonosítót</strong>, például rendelés- vagy számlaszámot, valamint egy <strong>átutalási közleményt</strong>.</li>
    <li>Válaszd ki a <strong>pontok</strong> és a <strong>sarkok</strong> stílusát, a <strong>színt</strong> és a kép <strong>formátumát</strong>.</li>
    <li>Kattints a <strong>Letöltés</strong> gombra, majd olvasd be a kódot a saját bankolási alkalmazásoddal, és ellenőrizd az adatokat, mielőtt megosztod.</li>
</ol>

<h2>Statikus vagy dinamikus?</h2>
<table>
    <thead>
        <tr><th></th><th>Statikus</th><th>Dinamikus</th></tr>
    </thead>
    <tbody>
        <tr><td>Tartalma</td><td>Bank és számlaszám</td><td>Bank, számlaszám és összeg</td></tr>
        <tr><td>Összeg</td><td>A fizető fél írja be</td><td>A fizető félnek előre kitöltve</td></tr>
        <tr><td>Ideális ehhez</td><td>Bolti pulton, piaci standon vagy borravalóősön lévő tábla</td><td>Számlák, online rendelések, lakbér és közös költségek</td></tr>
        <tr><td>Újrafelhasználás</td><td>Egyszer kinyomtatod, és minden fizetéshez használhatod</td><td>Minden összeghez új kódot kell készíteni</td></tr>
    </tbody>
</table>
<p>Mindkét típus tartalmazhat tranzakcióazonosítót és átutalási közleményt. A tranzakcióazonosító a közlemény elejére kerül, így megjelenik a számlakivonatodon, és minden befizetést összekapcsolhatsz a hozzá tartozó rendeléssel.</p>

<h2>Mit tartalmaz a banki átutalás QR-kódja</h2>
<p>A kód a bankok által világszerte használt EMVCo formátumú szöveget tárol, a következő mezőkkel:</p>
<ul>
    <li>A NAPAS séma azonosítója és a bank 6 számjegyű bankazonosító száma (BIN), például <code>970436</code> a Vietcombank esetében.</li>
    <li>A számlaszámod és a számlára történő átutalás szolgáltatáskódja.</li>
    <li>A pénznem (vietnami dong) és az ország (Vietnam).</li>
    <li>Dinamikus kód esetén az összeg.</li>
    <li>A tranzakcióazonosító a hivatkozás mezőben, valamint az átutalási közlemény, ha megadod őket.</li>
    <li>Ellenőrzőösszeg, amelynek segítségével a bankolási alkalmazások felismerik, ha a kód megsérült vagy megváltozott.</li>
</ul>

<h2>Tippek</h2>
<ul>
    <li>Az új kódot mindig olvasd be először a saját bankolási alkalmazásoddal, és ellenőrizd a megjelenő számlatulajdonos nevét.</li>
    <li>A bankolási alkalmazásban látható számlaszámot használd, ne a kártyaszámodat.</li>
    <li>Az átutalási közlemény legyen rövid és ékezetek nélküli. Az ékezeteket automatikusan eltávolítjuk.</li>
    <li>Ha statikus kódot nyomtatsz egy pultra, legyen legalább 3 cm széles, és tartsd sima és tiszta felületen.</li>
</ul>
