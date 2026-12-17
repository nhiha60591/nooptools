{{-- data-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir entre JSON, YAML, XML et CSV</h2>
<p>Passez vos données d’un format à l’autre sans écrire de script. Transformez une réponse d’API JSON en YAML pour un fichier de configuration, un export CSV en JSON pour votre application, ou un flux XML en JSON facile à exploiter.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Convertir dans tous les sens entre JSON, YAML, XML et CSV.</li>
    <li>Cliquer sur Inverser pour réutiliser la sortie comme entrée et changer le sens de conversion.</li>
    <li>Obtenir les nombres et les valeurs true/false issus du CSV et du XML sous forme de vrais nombres et booléens en JSON et en YAML.</li>
    <li>Voir une erreur claire, avec le numéro de ligne, lorsqu’un fichier CSV est mal formé.</li>
    <li>Télécharger le résultat avec la bonne extension.</li>
</ul>

<h2>Comment convertir des données</h2>
<ol>
    <li>Collez vos données dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Choisissez les formats De et Vers.</li>
    <li>Copiez le résultat ou téléchargez-le.</li>
</ol>

<h2>Quel format choisir ?</h2>
<table>
    <thead><tr><th>Format</th><th>Idéal pour</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>Les API et les applications web</td></tr>
        <tr><td>YAML</td><td>Les fichiers de configuration modifiés à la main, comme Docker Compose, Kubernetes et les pipelines CI</td></tr>
        <tr><td>XML</td><td>Les anciennes API, les flux et les documents avec des attributs</td></tr>
        <tr><td>CSV</td><td>Les tableaux pour tableurs comme Excel et Google Sheets</td></tr>
    </tbody>
</table>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
