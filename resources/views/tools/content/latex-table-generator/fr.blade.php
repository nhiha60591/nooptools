{{-- latex-table-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Créer des tableaux LaTeX à partir d'un tableur</h2>
<p>Saisir un tabular LaTeX à la main, c'est compter les esperluettes et échapper les symboles un par un. Collez vos résultats depuis Excel, Google Sheets ou un fichier CSV et obtenez un tableau prêt pour votre article ou votre thèse.</p>

<h2>À quoi sert cet outil ?</h2>
<ul>
    <li>Générer un environnement <code>table</code> et <code>tabular</code> complet.</li>
    <li>Échapper <code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> et les autres caractères spéciaux.</li>
    <li>Mettre la ligne d'en-tête en gras et ajouter des bordures, ou opter pour un rendu minimaliste.</li>
    <li>Aligner les colonnes à gauche, au centre ou à droite.</li>
</ul>

<h2>Mode d'emploi</h2>
<ol>
    <li>Copiez des cellules depuis votre tableur et collez-les dans le volet Entrée.</li>
    <li>Choisissez l'alignement, l'en-tête et les bordures.</li>
    <li>Copiez le code LaTeX dans votre document et modifiez la légende du tableau.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
