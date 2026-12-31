{{-- text-diff page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Repérez ce qui a changé entre deux textes</h2>
<p>Comparez deux versions d'un contrat, d'un article, d'une liste ou d'un morceau de code. Les lignes ajoutées et supprimées sont colorées, et les mots exacts qui ont changé ressortent.</p>

<h2>Comment comparer deux textes</h2>
<ol>
    <li>Collez la première version dans <strong>Texte original</strong>.</li>
    <li>Collez la seconde version dans <strong>Texte modifié</strong>.</li>
    <li>Activez <strong>Ignorer la casse</strong> ou <strong>Ignorer les espaces</strong> pour masquer les petites différences.</li>
    <li>Lisez le résultat, ou téléchargez-le sous forme de fichier .diff.</li>
</ol>

<h2>Comment lire le résultat</h2>
<table>
    <thead>
        <tr><th>Symbole</th><th>Signification</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>La ligne n'est présente que dans le texte original</td></tr>
        <tr><td><code>+</code></td><td>La ligne n'est présente que dans le texte modifié</td></tr>
        <tr><td>Aucun symbole</td><td>La ligne est présente dans les deux textes</td></tr>
    </tbody>
</table>
<p>Une ligne modifiée apparaît deux fois : une fois comme supprimée et une fois comme ajoutée. Les numéros à gauche correspondent à ses numéros de ligne dans chaque texte.</p>
