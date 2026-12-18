{{-- 2fa-code-generator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Obține un cod 2FA din cheia ta secretă</h2>
<p>Autentificarea în doi pași (2FA) cere un cod din 6 cifre care se schimbă la fiecare 30 de secunde. Aplicațiile de autentificare generează acest cod dintr-o cheie secretă, la fel ca acest instrument. Lipește cheia și apare codul curent, împreună cu un cronometru până la următorul cod.</p>
<p>Totul rulează în browserul tău. Secretul tău nu este trimis niciodată către serverele noastre și nu este salvat.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Copiază cheia secretă 2FA de pe site-ul pe care îl configurezi sau din copia ta de rezervă.</li>
    <li>Lipește-o în stânga. Poți lipi și un link <code>otpauth://</code> sau mai multe chei, câte una pe linie.</li>
    <li>Copiază codul înainte să se termine cronometrul. Un cod nou apare automat.</li>
    <li>Modifică <strong>Cifre</strong>, <strong>Perioadă (secunde)</strong> sau <strong>Algoritm</strong> doar dacă site-ul cere setări nestandard.</li>
</ol>

<h2>Ce poți lipi</h2>
<table>
    <thead>
        <tr><th>Date de intrare</th><th>Exemplu</th></tr>
    </thead>
    <tbody>
        <tr><td>Cheie secretă</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Cheie secretă cu spații</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Link otpauth:// dintr-un cod QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Setările din interiorul unui link <code>otpauth://</code>, cum ar fi numărul de cifre sau perioada, au prioritate față de opțiuni.</p>

<h2>Cum funcționează codurile 2FA</h2>
<p>Codurile respectă standardul TOTP (RFC 6238), folosit de Google Authenticator, Microsoft Authenticator, Authy și de majoritatea site-urilor.</p>
<ol>
    <li>Cheia secretă este decodificată din Base32 în octeți pe care îi împarți cu site-ul.</li>
    <li>Ora curentă este împărțită în intervale de 30 de secunde, astfel încât toată lumea obține același număr de interval.</li>
    <li>Un HMAC-SHA1 al numărului de interval, calculat cu secretul drept cheie, este redus la un număr de 6 cifre.</li>
    <li>Site-ul face același calcul. Dacă numerele coincid, ești autentificat.</li>
</ol>
<p>Deoarece sunt necesare doar ora și secretul, codurile funcționează și offline. Totuși, ceasul dispozitivului trebuie să fie corect.</p>

<h2>Păstrează-ți secretul în siguranță</h2>
<ul>
    <li>Un secret 2FA este la fel de sensibil ca o parolă. Oricine îl are poate genera codurile tale.</li>
    <li>Păstrează copiile de rezervă într-un manager de parole sau într-o notă criptată, niciodată într-un e-mail sau chat necriptat.</li>
    <li>Lipește secrete doar în instrumente care rulează în browser, ca acesta.</li>
</ul>
