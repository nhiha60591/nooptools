{{-- jwt-decoder page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-decode ang isang JSON Web Token</h2>
<p>Ang JWT ay may tatlong bahagi na Base64URL na pinaghihiwalay ng tuldok: isang header, isang payload na may mga claim, at isang signature. I-paste ang isang token para mabasa ang header at payload nito bilang naka-format na JSON at tingnan kung kailan ito mag-e-expire.</p>

<h2>Ano ang magagawa mo sa JWT decoder na ito?</h2>
<ul>
    <li>Basahin ang header (algorithm at uri ng token) at ang payload bilang naka-format na JSON.</li>
    <li>Tingnan ang issued-at, not-before at expiry times bilang mababasang petsa, kasama ang malinaw na status na expired o valid pa rin.</li>
    <li>I-paste ang buong <code>Authorization</code> header: awtomatikong tatanggalin ang <code>Bearer</code> prefix.</li>
</ul>

<h2>Paano i-decode ang JWT</h2>
<ol>
    <li>I-paste ang token sa Input pane, o i-click ang Sample.</li>
    <li>Basahin ang header, ang payload at ang mga time claim sa Output pane.</li>
</ol>

<h2>Mga karaniwang JWT claim</h2>
<table>
    <thead><tr><th>Claim</th><th>Kahulugan</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: kung sino ang tinutukoy ng token, karaniwang user ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: kung sino ang gumawa ng token</td></tr>
        <tr><td><code>aud</code></td><td>Audience: kung sino ang nilalayon ng token</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: kailan ginawa ang token</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: hindi valid ang token bago ang oras na ito</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: hindi na valid ang token pagkatapos ng oras na ito</td></tr>
    </tbody>
</table>
