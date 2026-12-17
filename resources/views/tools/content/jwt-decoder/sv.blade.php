{{-- jwt-decoder page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Avkoda en JSON Web Token</h2>
<p>En JWT består av tre Base64URL-delar som är åtskilda med punkter: en header, en payload med anspråken och en signatur. Klistra in en token för att läsa dess header och payload som formaterad JSON och kontrollera när den går ut.</p>

<h2>Vad kan du göra med den här JWT-avkodaren?</h2>
<ul>
    <li>Läsa headern (algoritm och tokentyp) och payloaden som formaterad JSON.</li>
    <li>Se tidpunkterna för utfärdad, giltig tidigast och utgång som läsbara datum, med en tydlig status för om den är utgången eller fortfarande giltig.</li>
    <li>Klistra in en hel <code>Authorization</code>-header: prefixet <code>Bearer</code> tas bort åt dig.</li>
</ul>

<h2>Så här avkodar du en JWT</h2>
<ol>
    <li>Klistra in token i indatarutan eller klicka på Exempel.</li>
    <li>Läs headern, payloaden och tidsanspråken i utdatarutan.</li>
</ol>

<h2>Vanliga JWT-anspråk</h2>
<table>
    <thead><tr><th>Anspråk</th><th>Betydelse</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: vem token gäller, oftast ett användar-ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: vem som skapade token</td></tr>
        <tr><td><code>aud</code></td><td>Audience: vem token är avsedd för</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: när token skapades</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: token är inte giltig före denna tidpunkt</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: token är inte giltig efter denna tidpunkt</td></tr>
    </tbody>
</table>
