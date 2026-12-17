{{-- excel-to-html page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transformer des cellules de tableur en tableau HTML</h2>
<p>Copiez une plage de cellules depuis Excel, Google Sheets ou Numbers et collez-la ici. Vous obtenez un tableau HTML propre à insérer dans une page, un e-mail ou un CMS, avec un aperçu du rendu.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Collez des cellules directement depuis un tableur (séparées par des tabulations) ou utilisez du CSV.</li>
    <li>Utilisez la première ligne comme en-tête avec des cellules <code>&lt;th&gt;</code>, ou désactivez cette option.</li>
    <li>Conservez les retours à la ligne à l’intérieur des cellules sous forme de <code>&lt;br&gt;</code>.</li>
    <li>Obtenez un résultat sûr : les caractères spéciaux sont échappés.</li>
</ul>

<h2>Comment convertir un fichier Excel en HTML</h2>
<ol>
    <li>Sélectionnez les cellules dans votre tableur et copiez-les.</li>
    <li>Collez-les dans le volet Entrée.</li>
    <li>Indiquez si la première ligne est un en-tête.</li>
    <li>Copiez le HTML ou téléchargez-le sous forme de fichier.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
