{{-- xml-formatter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formater et valider du XML</h2>
<p>Transformez une seule ligne de XML en une arborescence proprement indentée. Idéal pour les réponses d'API, les messages SOAP, les sitemaps, les flux RSS, les layouts Android ou les fichiers Maven.</p>

<h2>Que pouvez-vous faire avec ce formateur XML ?</h2>
<ul>
    <li>Indenter les éléments imbriqués avec 2 espaces, 4 espaces ou des tabulations.</li>
    <li>Garder les éléments courts comme <code>&lt;name&gt;Ada&lt;/name&gt;</code> sur une seule ligne.</li>
    <li>Conserver les commentaires, les sections CDATA et la déclaration XML.</li>
    <li>Vérifier que le XML est bien formé. Les erreurs indiquent la ligne et la colonne.</li>
    <li>Télécharger le résultat sous forme de fichier <code>.xml</code>.</li>
</ul>

<h2>Comment formater du XML</h2>
<ol>
    <li>Collez votre XML dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Choisissez l'indentation.</li>
    <li>Copiez le XML formaté ou téléchargez-le.</li>
</ol>

<h2>Le XML bien formé en bref</h2>
<p>Un XML bien formé possède exactement un élément racine, ferme chaque balise, imbrique les balises sans chevauchement et place les valeurs d'attribut entre guillemets. Dans le texte, les caractères <code>&lt;</code> et <code>&amp;</code> doivent s'écrire <code>&amp;lt;</code> et <code>&amp;amp;</code>.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
