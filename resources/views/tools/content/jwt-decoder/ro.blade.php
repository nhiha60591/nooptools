{{-- jwt-decoder page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Decodifică un JSON Web Token</h2>
<p>Un JWT este format din trei părți în Base64URL, separate prin puncte: un header, un payload cu revendicările și o semnătură. Lipește un token pentru a citi headerul și payload-ul ca JSON formatat și pentru a verifica când expiră.</p>

<h2>Ce poți face cu acest decodificator JWT?</h2>
<ul>
    <li>Citești headerul (algoritmul și tipul tokenului) și payload-ul ca JSON formatat.</li>
    <li>Vezi momentul emiterii, data de la care este valid și data expirării sub formă de date ușor de citit, cu un statut clar de expirat sau încă valid.</li>
    <li>Lipești un <code>Authorization</code> header întreg: prefixul <code>Bearer</code> este eliminat automat.</li>
</ul>

<h2>Cum decodifici un JWT</h2>
<ol>
    <li>Lipește tokenul în panoul de intrare sau apasă pe Exemplu.</li>
    <li>Citește headerul, payload-ul și revendicările de timp în panoul de ieșire.</li>
</ol>

<h2>Revendicări JWT frecvente</h2>
<table>
    <thead><tr><th>Revendicare</th><th>Semnificație</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subiect: despre cine este tokenul, de obicei un ID de utilizator</td></tr>
        <tr><td><code>iss</code></td><td>Emitent: cine a creat tokenul</td></tr>
        <tr><td><code>aud</code></td><td>Audiență: pentru cine este destinat tokenul</td></tr>
        <tr><td><code>iat</code></td><td>Emis la: când a fost creat tokenul</td></tr>
        <tr><td><code>nbf</code></td><td>Nu înainte de: tokenul nu este valid înainte de acest moment</td></tr>
        <tr><td><code>exp</code></td><td>Expiră la: tokenul nu este valid după acest moment</td></tr>
    </tbody>
</table>
