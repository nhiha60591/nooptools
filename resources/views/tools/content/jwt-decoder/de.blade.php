{{-- jwt-decoder page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token dekodieren</h2>
<p>Ein JWT besteht aus drei durch Punkte getrennten Base64URL-Teilen: einem Header, einer Payload mit den Claims und einer Signatur. Füge ein Token ein, um Header und Payload als formatiertes JSON zu lesen und zu prüfen, wann es abläuft.</p>

<h2>Was kannst du mit diesem JWT-Decoder machen?</h2>
<ul>
    <li>Den Header (Algorithmus und Tokentyp) und die Payload als formatiertes JSON lesen.</li>
    <li>Ausstellungszeitpunkt, „Nicht gültig vor“ und Ablaufzeit als lesbare Datumsangaben sehen, mit einem eindeutigen Status „abgelaufen“ oder „noch gültig“.</li>
    <li>Einen kompletten <code>Authorization</code>-Header einfügen: Das Präfix <code>Bearer</code> wird automatisch entfernt.</li>
</ul>

<h2>So dekodierst du ein JWT</h2>
<ol>
    <li>Füge das Token in den Eingabebereich ein oder klicke auf „Beispiel“.</li>
    <li>Lies Header, Payload und Zeit-Claims im Ausgabebereich ab.</li>
</ol>

<h2>Häufige JWT-Claims</h2>
<table>
    <thead><tr><th>Claim</th><th>Bedeutung</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: auf wen sich das Token bezieht, meist eine Benutzer-ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: wer das Token erstellt hat</td></tr>
        <tr><td><code>aud</code></td><td>Audience: für wen das Token bestimmt ist</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: wann das Token erstellt wurde</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: Das Token ist vor diesem Zeitpunkt nicht gültig</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: Das Token ist nach diesem Zeitpunkt nicht mehr gültig</td></tr>
    </tbody>
</table>
