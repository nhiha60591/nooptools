{{-- uuid-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUID-k és ULID-k generálása</h2>
<p>Egyedi azonosítókat hozhat létre adatbázis-sorokhoz, API-erőforrásokhoz, fájlokhoz és teszteléshez használt adatokhoz. Egyszerre legfeljebb 500 darabot generálhat, és soronként egyet-egyet másolhat listaként.</p>

<h2>Mire használható ez a generátor?</h2>
<ul>
    <li>Véletlenszerű UUID v4, időrendben rendezhető UUID v7 vagy ULID értékek generálása.</li>
    <li>1 és 500 közötti számú azonosító létrehozása egyszerre, kisbetűs vagy nagybetűs formában.</li>
    <li>Azonosítók kérése a böngésző biztonságos véletlenszám-generátorától.</li>
</ul>

<h2>Hogyan generálhat UUID-kat?</h2>
<ol>
    <li>Válassza ki a típust és azt, hány darabra van szüksége.</li>
    <li>Kattintson a Generálás gombra új köteg létrehozásához.</li>
    <li>Másolja a listát, vagy töltse le szövegfájlként.</li>
</ol>

<h2>UUID v4, UUID v7 vagy ULID?</h2>
<table>
    <thead><tr><th>Típus</th><th>Példa</th><th>Legjobb használati terület</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Általános használat, ha a sorrend nem számít</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Adatbázis-elsődleges kulcsok: az új azonosítók a régebbiek után rendeződnek, ezáltal az indexek gyorsak maradnak</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Rövid, rendezhető azonosítók, amelyeket könnyű olvasni és URL-ekben használni</td></tr>
    </tbody>
</table>
