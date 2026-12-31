{{-- regex-tester page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Probeer een patroon uit voordat je het gebruikt</h2>
<p>Typ een reguliere expressie en een tekst om meteen te zien waarmee die overeenkomt. Elke overeenkomst wordt gemarkeerd en weergegeven met positie en groepen.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Typ het patroon zonder slashes en zet de vlaggen aan die je nodig hebt.</li>
    <li>Plak de tekst waarin je wilt zoeken.</li>
    <li>Vul eventueel <strong>Vervangen door</strong> in om een voorbeeld te zien van de tekst na het vervangen.</li>
</ol>

<h2>Snelle referentie</h2>
<table>
    <thead>
        <tr><th>Patroon</th><th>Komt overeen met</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Een cijfer</td></tr>
        <tr><td><code>\w</code></td><td>Een letter van a tot z, een cijfer of een underscore</td></tr>
        <tr><td><code>\s</code></td><td>Een spatie, tab of regeleinde</td></tr>
        <tr><td><code>.</code></td><td>Elk teken behalve een regeleinde</td></tr>
        <tr><td><code>a*</code></td><td>Nul of meer keer</td></tr>
        <tr><td><code>a+</code></td><td>Een of meer keer</td></tr>
        <tr><td><code>a?</code></td><td>Nul of één keer</td></tr>
        <tr><td><code>[abc]</code></td><td>Een van deze tekens</td></tr>
        <tr><td><code>(abc)</code></td><td>Een groep die je opnieuw kunt gebruiken als <code>$1</code></td></tr>
        <tr><td><code>^</code> en <code>$</code></td><td>Het begin en het einde van de tekst, of van elke regel met de vlag m</td></tr>
    </tbody>
</table>
