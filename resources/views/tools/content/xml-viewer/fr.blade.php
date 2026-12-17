{{-- xml-viewer page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explorez le XML sous forme d'arbre</h2>
<p>Les gros fichiers XML, comme les flux, les réponses SOAP et les fichiers de configuration, sont difficiles à lire en texte brut. Collez-les ici pour parcourir les éléments sous forme d'arbre, rechercher n'importe quelle balise, attribut ou valeur, et copier le chemin d'un nœud.</p>

<h2>Que pouvez-vous faire avec cette visionneuse XML ?</h2>
<ul>
    <li>Ouvrez et fermez les éléments, ou dépliez et repliez tout d'un coup.</li>
    <li>Affichez les attributs sous forme de clés <code>@name</code> à côté des éléments enfants.</li>
    <li>Recherchez dans les balises, les attributs et le texte. Les correspondances sont surlignées et rendues visibles.</li>
    <li>Cliquez sur un nœud pour copier son chemin, par exemple <code>$.catalog.book[0].title</code>.</li>
    <li>Copiez ou téléchargez le XML, joliment indenté. Les erreurs indiquent la ligne et la colonne.</li>
</ul>

<h2>Comment afficher du XML</h2>
<ol>
    <li>Collez le XML dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Parcourez l'arbre à droite et ouvrez les nœuds dont vous avez besoin.</li>
    <li>Recherchez une balise ou une valeur, ou cliquez sur une ligne pour voir son chemin.</li>
    <li>Copiez ou téléchargez le XML formaté.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
