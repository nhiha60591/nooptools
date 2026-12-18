{{-- 2fa-code-generator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Een 2FA-code ophalen met je geheime sleutel</h2>
<p>Tweestapsverificatie (2FA) vraagt om een 6-cijferige code die elke 30 seconden verandert. Authenticator-apps maken die code uit een geheime sleutel, en dat doet dit hulpmiddel ook. Plak de sleutel en de huidige code verschijnt, met een afteller tot de volgende.</p>
<p>Alles draait in je browser. Je geheime sleutel wordt nooit naar onze servers gestuurd of opgeslagen.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Kopieer de geheime 2FA-sleutel van de website die je instelt, of uit je back-up.</li>
    <li>Plak de sleutel links. Je kunt ook een <code>otpauth://</code>-link plakken, of meerdere sleutels, één per regel.</li>
    <li>Kopieer de code voordat de afteller afloopt. Er verschijnt automatisch een nieuwe code.</li>
    <li>Wijzig <strong>Cijfers</strong>, <strong>Periode (seconden)</strong> of <strong>Algoritme</strong> alleen als de website niet-standaardinstellingen vraagt.</li>
</ol>

<h2>Wat je kunt plakken</h2>
<table>
    <thead>
        <tr><th>Invoer</th><th>Voorbeeld</th></tr>
    </thead>
    <tbody>
        <tr><td>Geheime sleutel</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Geheime sleutel met spaties</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>otpauth://-link uit een QR-code</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Instellingen in een <code>otpauth://</code>-link, zoals het aantal cijfers of de periode, hebben voorrang op de opties.</p>

<h2>Hoe 2FA-codes werken</h2>
<p>De codes volgen de TOTP-standaard (RFC 6238), die wordt gebruikt door Google Authenticator, Microsoft Authenticator, Authy en de meeste websites.</p>
<ol>
    <li>De geheime sleutel wordt van Base32 omgezet naar bytes die jij en de website delen.</li>
    <li>De huidige tijd wordt verdeeld in stappen van 30 seconden, zodat iedereen hetzelfde stapnummer krijgt.</li>
    <li>Een HMAC-SHA1 van het stapnummer, met de geheime sleutel als sleutel, wordt teruggebracht tot een getal van 6 cijfers.</li>
    <li>De website voert dezelfde berekening uit. Komen de getallen overeen, dan ben je ingelogd.</li>
</ol>
<p>Omdat alleen de tijd en de geheime sleutel nodig zijn, werken de codes ook offline. De klok van je apparaat moet wel kloppen.</p>

<h2>Bewaar je geheime sleutel veilig</h2>
<ul>
    <li>Een geheime 2FA-sleutel is net zo gevoelig als een wachtwoord. Wie hem heeft, kan jouw codes maken.</li>
    <li>Bewaar back-ups in een wachtwoordmanager of een versleutelde notitie, nooit in gewone e-mail of chat.</li>
    <li>Plak geheime sleutels alleen in hulpmiddelen die in je browser draaien, zoals dit.</li>
</ul>
