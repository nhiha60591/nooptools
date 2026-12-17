{{-- jwt-decoder page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Een JSON Web Token decoderen</h2>
<p>Een JWT bestaat uit drie Base64URL-delen, gescheiden door punten: een header, een payload met de claims en een handtekening. Plak een token om de header en payload als opgemaakte JSON te lezen en te zien wanneer het verloopt.</p>

<h2>Wat kun je met deze JWT-decoder doen?</h2>
<ul>
    <li>De header (algoritme en tokentype) en de payload als opgemaakte JSON lezen.</li>
    <li>De tijdstippen van uitgifte, niet-geldig-vóór en verloop zien als leesbare datums, met een duidelijke status: verlopen of nog geldig.</li>
    <li>Een volledige <code>Authorization</code>-header plakken: het voorvoegsel <code>Bearer</code> wordt voor je verwijderd.</li>
</ul>

<h2>Hoe decodeer je een JWT</h2>
<ol>
    <li>Plak het token in het invoerveld, of klik op Voorbeeld.</li>
    <li>Lees de header, de payload en de tijdclaims in het uitvoerveld.</li>
</ol>

<h2>Veelvoorkomende JWT-claims</h2>
<table>
    <thead><tr><th>Claim</th><th>Betekenis</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: over wie het token gaat, meestal een gebruikers-ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: wie het token heeft aangemaakt</td></tr>
        <tr><td><code>aud</code></td><td>Audience: voor wie het token bedoeld is</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: wanneer het token is aangemaakt</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: het token is niet geldig vóór dit tijdstip</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: het token is niet geldig na dit tijdstip</td></tr>
    </tbody>
</table>
