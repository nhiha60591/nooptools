{{-- markdown-table-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Créer des tableaux Markdown à partir d'un tableur</h2>
<p>Écrire des tableaux Markdown à la main est long et source d'erreurs. Copiez des cellules depuis Excel ou Google Sheets, collez-les ici et obtenez un tableau bien aligné en texte brut, qui s'affiche correctement sur GitHub.</p>

<h2>À quoi sert cet outil ?</h2>
<ul>
    <li>Coller des cellules de tableur ou du CSV.</li>
    <li>Compléter les colonnes avec des espaces pour que le tableau reste lisible en texte brut.</li>
    <li>Aligner les colonnes à gauche, au centre ou à droite.</li>
    <li>Échapper les caractères <code>|</code> dans les cellules.</li>
</ul>

<h2>Mode d'emploi</h2>
<ol>
    <li>Copiez des cellules de votre tableur et collez-les dans le panneau Entrée.</li>
    <li>Choisissez l'alignement et indiquez si la première ligne est un en-tête.</li>
    <li>Copiez le Markdown dans votre README, votre ticket ou vos notes.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
