{{-- timestamp-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir des timestamps Unix et des dates</h2>
<p>Un timestamp Unix compte les secondes écoulées depuis le 1er janvier 1970 à 00:00 UTC. Les logs, les bases de données et les API l’utilisent, car il est court et ne dépend d’aucun fuseau horaire. Cet outil transforme un timestamp en date lisible, et une date en timestamp.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Collez des secondes Unix, des millisecondes Unix ou une date comme <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Affichez l’heure en secondes, en millisecondes, en ISO 8601, en UTC et dans votre fuseau horaire, en un coup d’œil.</li>
    <li>Voyez combien de temps s’est écoulé depuis ce moment, ou dans combien de temps il aura lieu.</li>
</ul>

<h2>Comment convertir un timestamp</h2>
<ol>
    <li>Collez un timestamp ou une date dans le volet Entrée. Cliquez sur Exemple pour en essayer un.</li>
    <li>Consultez tous les formats dans le volet Sortie et copiez celui dont vous avez besoin.</li>
</ol>

<h2>Formats de timestamp</h2>
<table>
    <thead><tr><th>Format</th><th>Exemple</th><th>Utilisé par</th></tr></thead>
    <tbody>
        <tr><td>Secondes Unix (10 chiffres)</td><td><code>1767225600</code></td><td>La plupart des bases de données, PHP, Python, JWT</td></tr>
        <tr><td>Millisecondes Unix (13 chiffres)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API JSON</td></tr>
    </tbody>
</table>
