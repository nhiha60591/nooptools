{{-- jwt-decoder page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Decode a JSON Web Token</h2>
<p>A JWT is three Base64URL parts separated by dots: a header, a payload with the claims, and a signature. Paste a token to read its header and payload as formatted JSON and check when it expires.</p>

<h2>What can you do with this JWT decoder?</h2>
<ul>
    <li>Read the header (algorithm and token type) and the payload as formatted JSON.</li>
    <li>See the issued-at, not-before and expiry times as readable dates, with a clear expired or still-valid status.</li>
    <li>Paste a whole <code>Authorization</code> header: the <code>Bearer</code> prefix is removed for you.</li>
</ul>

<h2>How to decode a JWT</h2>
<ol>
    <li>Paste the token into the Input pane, or click Sample.</li>
    <li>Read the header, the payload and the time claims in the Output pane.</li>
</ol>

<h2>Common JWT claims</h2>
<table>
    <thead><tr><th>Claim</th><th>Meaning</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: who the token is about, usually a user ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: who created the token</td></tr>
        <tr><td><code>aud</code></td><td>Audience: who the token is meant for</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: when the token was created</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: the token is not valid before this time</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: the token is not valid after this time</td></tr>
    </tbody>
</table>
