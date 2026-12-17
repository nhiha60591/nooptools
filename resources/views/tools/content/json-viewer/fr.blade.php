{{-- json-viewer page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explorer du JSON en arborescence</h2>
<p>Les longues réponses d'API et les fichiers de configuration sont difficiles à lire en texte brut. Collez-les ici et parcourez les données sous forme d'arborescence : n'ouvrez que les parties qui vous intéressent, recherchez une clé ou une valeur, et copiez le chemin exact de n'importe quel champ.</p>

<h2>Que pouvez-vous faire avec cette visionneuse JSON ?</h2>
<ul>
    <li>Ouvrir et fermer les objets et les tableaux, ou tout déplier et tout replier d'un coup.</li>
    <li>Voir combien d'éléments contient chaque objet et chaque tableau, par exemple <code>{4}</code> ou <code>[3]</code>.</li>
    <li>Rechercher des clés et des valeurs. Les résultats sont surlignés et l'arborescence s'ouvre pour les afficher.</li>
    <li>Cliquer sur une ligne pour obtenir son chemin, comme <code>$.employees.employee[0].firstName</code>, prêt à l'emploi dans votre code.</li>
    <li>Ouvrir en un clic les liens contenus dans les chaînes.</li>
    <li>Copier ou télécharger le JSON formaté, avec les clés triées si vous le souhaitez.</li>
</ul>

<h2>Comment visualiser du JSON</h2>
<ol>
    <li>Collez votre JSON dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Parcourez l'arborescence à droite. Cliquez sur les flèches pour ouvrir ou fermer un nœud.</li>
    <li>Saisissez du texte dans le champ de recherche pour trouver une clé ou une valeur.</li>
    <li>Cliquez sur une ligne et utilisez Copier le chemin pour copier son emplacement dans le document.</li>
</ol>

<h2>Lire l'arborescence</h2>
<table>
    <thead><tr><th>Affichage</th><th>Signification</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Un objet avec 3 clés.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Un tableau avec 2 éléments. Les éléments sont numérotés à partir de 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Une chaîne.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Un nombre, un booléen et une valeur vide.</td></tr>
    </tbody>
</table>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
