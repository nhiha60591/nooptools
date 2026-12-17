{{-- jwt-decoder page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token dekódolása</h2>
<p>A JWT három Base64URL-részből áll, amelyeket pontok választanak el egymástól: egy fejléc, az állításokat tartalmazó payload és egy aláírás. Illessze be a tokent, hogy a fejlécét és payloadját formázott JSON-ként olvashassa, és megnézhesse, mikor jár le.</p>

<h2>Mire használható ez a JWT dekódoló?</h2>
<ul>
    <li>A fejléc (algoritmus és tokentípus) és a payload olvasása formázott JSON-ként.</li>
    <li>A kiállítás ideje, a nem érvényes before és a lejárati idő olvasható dátumként, egyértelmű lejárt vagy még érvényes állapottal.</li>
    <li>Teljes <code>Authorization</code> fejléc beillesztése: a <code>Bearer</code> előtagot a rendszer automatikusan eltávolítja.</li>
</ul>

<h2>Hogyan dekódolhat JWT-t?</h2>
<ol>
    <li>Illessze be a tokent a Bemenet panelbe, vagy kattintson a Minta gombra.</li>
    <li>A Kimenet panelben olvassa le a fejlécet, a payloadot és az időre vonatkozó állításokat.</li>
</ol>

<h2>Gyakori JWT-állítások</h2>
<table>
    <thead><tr><th>Állítás</th><th>Jelentés</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject (alany): kiről szól a token, általában egy felhasználói azonosító</td></tr>
        <tr><td><code>iss</code></td><td>Issuer (kiállító): ki hozta létre a tokent</td></tr>
        <tr><td><code>aud</code></td><td>Audience (címzett): kinek szól a token</td></tr>
        <tr><td><code>iat</code></td><td>Issued at (kiállítás ideje): mikor jött létre a token</td></tr>
        <tr><td><code>nbf</code></td><td>Not before (nem érvényes before): a token ez előtt az időpont előtt nem érvényes</td></tr>
        <tr><td><code>exp</code></td><td>Expires at (lejárat ideje): a token ez az időpont után nem érvényes</td></tr>
    </tbody>
</table>
