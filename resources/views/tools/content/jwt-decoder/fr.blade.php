{{-- jwt-decoder page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Décoder un JSON Web Token</h2>
<p>Un JWT se compose de trois parties encodées en Base64URL et séparées par des points : un en-tête, un payload contenant les claims, et une signature. Collez un token pour afficher son en-tête et son payload en JSON formaté, et vérifier quand il expire.</p>

<h2>Que pouvez-vous faire avec ce décodeur JWT ?</h2>
<ul>
    <li>Lire l'en-tête (algorithme et type de token) et le payload en JSON formaté.</li>
    <li>Afficher les dates d'émission, de début de validité et d'expiration sous forme lisible, avec un statut clair : expiré ou encore valide.</li>
    <li>Coller un en-tête <code>Authorization</code> complet : le préfixe <code>Bearer</code> est retiré automatiquement.</li>
</ul>

<h2>Comment décoder un JWT</h2>
<ol>
    <li>Collez le token dans le volet Entrée, ou cliquez sur Exemple.</li>
    <li>Lisez l'en-tête, le payload et les claims temporels dans le volet Sortie.</li>
</ol>

<h2>Claims JWT courants</h2>
<table>
    <thead><tr><th>Claim</th><th>Signification</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Sujet : la personne concernée par le token, généralement un identifiant utilisateur</td></tr>
        <tr><td><code>iss</code></td><td>Émetteur : qui a créé le token</td></tr>
        <tr><td><code>aud</code></td><td>Audience : à qui le token est destiné</td></tr>
        <tr><td><code>iat</code></td><td>Émis le : date de création du token</td></tr>
        <tr><td><code>nbf</code></td><td>Pas avant : le token n'est pas valide avant cette date</td></tr>
        <tr><td><code>exp</code></td><td>Expire le : le token n'est plus valide après cette date</td></tr>
    </tbody>
</table>
