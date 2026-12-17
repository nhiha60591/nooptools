{{-- jwt-decoder page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Decodifica un JSON Web Token</h2>
<p>Un JWT è composto da tre parti in Base64URL separate da punti: un header, un payload con i claim e una firma. Incolla un token per leggere il suo header e il payload come JSON formattato e controllare quando scade.</p>

<h2>Cosa puoi fare con questo decodificatore JWT?</h2>
<ul>
    <li>Leggere l'header (algoritmo e tipo di token) e il payload come JSON formattato.</li>
    <li>Vedere le date di emissione, di validità iniziale e di scadenza in formato leggibile, con uno stato chiaro di scaduto o ancora valido.</li>
    <li>Incollare un intero header <code>Authorization</code>: il prefisso <code>Bearer</code> viene rimosso automaticamente.</li>
</ul>

<h2>Come decodificare un JWT</h2>
<ol>
    <li>Incolla il token nel riquadro Input, oppure clicca su Esempio.</li>
    <li>Leggi l'header, il payload e i claim temporali nel riquadro Output.</li>
</ol>

<h2>Claim JWT comuni</h2>
<table>
    <thead><tr><th>Claim</th><th>Significato</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: a chi si riferisce il token, di solito un ID utente</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: chi ha creato il token</td></tr>
        <tr><td><code>aud</code></td><td>Audience: per chi è destinato il token</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: quando il token è stato creato</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: il token non è valido prima di questo momento</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: il token non è valido dopo questo momento</td></tr>
    </tbody>
</table>
