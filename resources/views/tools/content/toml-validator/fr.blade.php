{{-- toml-validator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Valider des fichiers de configuration TOML</h2>
<p>TOML est le format de configuration utilisé par Cargo, pyproject.toml, Hugo et bien d'autres outils. Un guillemet manquant ou une clé en double peut suffire à bloquer une compilation. Collez votre fichier ici pour trouver rapidement le problème.</p>

<h2>Que pouvez-vous faire avec cet outil ?</h2>
<ul>
    <li>Vérifier la syntaxe selon TOML 1.0.</li>
    <li>Voir la ligne et la colonne exactes de la première erreur.</li>
    <li>Repérer les clés en double, les dates incorrectes et les chaînes ou tableaux non fermés.</li>
    <li>Obtenir le nombre de tables et de clés lorsque le fichier est valide.</li>
</ul>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Collez votre TOML dans le panneau Entrée, ou ouvrez un fichier <code>.toml</code>.</li>
    <li>Lisez le résultat : TOML valide, ou l'erreur avec sa ligne et sa colonne.</li>
    <li>Corrigez la ligne et vérifiez à nouveau.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
