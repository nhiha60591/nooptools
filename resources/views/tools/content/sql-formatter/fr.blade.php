{{-- sql-formatter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formater des requêtes SQL</h2>
<p>Collez une longue requête sur une seule ligne tirée de votre code, d’un log d’ORM ou d’un rapport de requêtes lentes, et obtenez un SQL propre avec une clause par ligne. Un SQL lisible est plus facile à relire, à déboguer et à coller dans une pull request.</p>

<h2>Que pouvez-vous faire avec ce formateur SQL ?</h2>
<ul>
    <li>Formater en SQL standard, MySQL, PostgreSQL, SQLite, SQL Server ou Oracle PL/SQL.</li>
    <li>Écrire les mots-clés en MAJUSCULES ou en minuscules, ou les garder tels que saisis.</li>
    <li>Indenter avec 2 espaces, 4 espaces ou des tabulations.</li>
    <li>Formater plusieurs instructions à la fois, séparées par des points-virgules.</li>
</ul>

<h2>Comment formater du SQL</h2>
<ol>
    <li>Collez votre SQL dans le volet Entrée, ou cliquez sur Ouvrir un fichier pour charger un fichier <code>.sql</code>.</li>
    <li>Choisissez le dialecte de votre base de données, la casse des mots-clés et l’indentation.</li>
    <li>Copiez le résultat ou téléchargez-le sous forme de fichier <code>.sql</code>.</li>
</ol>

<h2>Bon à savoir</h2>
<p>Le formateur modifie uniquement les espaces et la casse des mots-clés. Il n’exécute jamais votre requête et ne se connecte à aucune base de données : il ne peut donc pas savoir si les tables ou les colonnes existent.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
