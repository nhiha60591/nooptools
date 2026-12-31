{{-- yaml-formatter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Un YAML bien présenté, en toute confiance</h2>
<p>Le YAML repose sur l'indentation : une seule espace en trop ou en moins peut casser un fichier de configuration. Cet outil vérifie le fichier et le réécrit avec une indentation régulière, sans modifier aucune valeur.</p>

<h2>Comment formater du YAML</h2>
<ol>
    <li>Collez votre YAML ou ouvrez un fichier.</li>
    <li>Choisissez 2 ou 4 espaces.</li>
    <li>Activez <strong>Trier les clés</strong> si vous voulez les clés par ordre alphabétique.</li>
    <li>Copiez ou téléchargez le résultat. Si le fichier contient une erreur, vous verrez sa ligne et sa colonne.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />

<h2>Erreurs courantes en YAML</h2>
<ul>
    <li>Utiliser des tabulations au lieu d'espaces</li>
    <li>Oublier l'espace après les deux-points, comme dans <code>name:Demo</code></li>
    <li>Écrire un numéro de version tel que <code>1.10</code> sans guillemets, ce que beaucoup de programmes lisent comme le nombre 1,1</li>
</ul>
