{{-- case-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du texte entre différentes casses</h2>
<p>Renommez variables, colonnes et clés en quelques secondes. Collez un nom par ligne et convertissez-les tous en camelCase, snake_case, kebab-case ou une autre casse. Le convertisseur découpe correctement les mots, même dans une saisie mixte comme <code>getUserByID</code> ou <code>HTTP response</code>.</p>

<h2>Que pouvez-vous faire avec ce convertisseur de casse ?</h2>
<ul>
    <li>Convertir en camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, minuscules ou MAJUSCULES.</li>
    <li>Convertir toute une liste d'un coup : chaque ligne est convertie séparément.</li>
    <li>Utiliser n'importe quelle langue, lettres accentuées comprises.</li>
</ul>

<h2>Comment convertir la casse</h2>
<ol>
    <li>Collez votre texte dans le volet Entrée, un nom par ligne.</li>
    <li>Choisissez la casse.</li>
    <li>Copiez le résultat.</li>
</ol>

<h2>Les casses en un coup d'œil</h2>
<table>
    <thead><tr><th>Casse</th><th>Exemple</th><th>Usage courant</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variables JavaScript et Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Noms de classes et de composants</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby et colonnes de base de données</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, classes CSS et noms de fichiers</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constantes et variables d'environnement</td></tr>
    </tbody>
</table>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
