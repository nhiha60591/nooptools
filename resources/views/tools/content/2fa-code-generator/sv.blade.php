{{-- 2fa-code-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hämta en 2FA-kod från din hemliga nyckel</h2>
<p>Tvåfaktorsautentisering (2FA) kräver en sexsiffrig kod som byts var 30:e sekund. Autentiseringsappar skapar koden från en hemlig nyckel, och det gör det här verktyget också. Klistra in nyckeln så visas den aktuella koden, med en nedräkning till nästa.</p>
<p>Allt körs i din webbläsare. Din hemliga nyckel skickas aldrig till våra servrar och sparas inte.</p>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Kopiera den hemliga 2FA-nyckeln från webbplatsen du ställer in, eller från din säkerhetskopia.</li>
    <li>Klistra in den till vänster. Du kan också klistra in en <code>otpauth://</code>-länk, eller flera nycklar, en per rad.</li>
    <li>Kopiera koden innan nedräkningen tar slut. En ny kod visas automatiskt.</li>
    <li>Ändra <strong>Siffror</strong>, <strong>Period (sekunder)</strong> eller <strong>Algoritm</strong> bara om webbplatsen kräver ovanliga inställningar.</li>
</ol>

<h2>Vad du kan klistra in</h2>
<table>
    <thead>
        <tr><th>Indata</th><th>Exempel</th></tr>
    </thead>
    <tbody>
        <tr><td>Hemlig nyckel</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Hemlig nyckel med mellanslag</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>otpauth://-länk från en QR-kod</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Inställningar i en <code>otpauth://</code>-länk, till exempel antal siffror eller period, har företräde framför alternativen.</p>

<h2>Så fungerar 2FA-koder</h2>
<p>Koderna följer standarden TOTP (RFC 6238), som används av Google Authenticator, Microsoft Authenticator, Authy och de flesta webbplatser.</p>
<ol>
    <li>Den hemliga nyckeln avkodas från Base32 till bytes som du och webbplatsen delar.</li>
    <li>Den aktuella tiden delas upp i steg om 30 sekunder, så att alla får samma stegnummer.</li>
    <li>En HMAC-SHA1 av stegnumret, med den hemliga nyckeln som nyckel, kortas ner till ett sexsiffrigt tal.</li>
    <li>Webbplatsen gör samma beräkning. Om talen stämmer överens blir du inloggad.</li>
</ol>
<p>Eftersom det bara krävs tid och den hemliga nyckeln fungerar koderna offline. Enhetens klocka måste dock gå rätt.</p>

<h2>Skydda din hemliga nyckel</h2>
<ul>
    <li>En hemlig 2FA-nyckel är lika känslig som ett lösenord. Den som har den kan skapa dina koder.</li>
    <li>Förvara säkerhetskopior i en lösenordshanterare eller en krypterad anteckning, aldrig i vanlig e-post eller chatt.</li>
    <li>Klistra bara in hemliga nycklar i verktyg som körs i webbläsaren, som det här.</li>
</ul>
