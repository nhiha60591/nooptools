{{-- regex-tester page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Testez un motif avant de l'utiliser</h2>
<p>Saisissez une expression régulière et un texte pour voir immédiatement ce qu'elle trouve. Chaque correspondance est surlignée et listée avec sa position et ses groupes.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Saisissez le motif sans barres obliques et activez les drapeaux dont vous avez besoin.</li>
    <li>Collez le texte à analyser.</li>
    <li>Si vous le souhaitez, renseignez <strong>Remplacer par</strong> pour voir le texte après remplacement.</li>
</ol>

<h2>Aide-mémoire</h2>
<table>
    <thead>
        <tr><th>Motif</th><th>Correspond à</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Un chiffre</td></tr>
        <tr><td><code>\w</code></td><td>Une lettre de a à z, un chiffre ou un tiret bas</td></tr>
        <tr><td><code>\s</code></td><td>Une espace, une tabulation ou un saut de ligne</td></tr>
        <tr><td><code>.</code></td><td>N'importe quel caractère sauf un saut de ligne</td></tr>
        <tr><td><code>a*</code></td><td>Zéro fois ou plus</td></tr>
        <tr><td><code>a+</code></td><td>Une fois ou plus</td></tr>
        <tr><td><code>a?</code></td><td>Zéro ou une fois</td></tr>
        <tr><td><code>[abc]</code></td><td>L'un de ces caractères</td></tr>
        <tr><td><code>(abc)</code></td><td>Un groupe que vous pouvez réutiliser avec <code>$1</code></td></tr>
        <tr><td><code>^</code> et <code>$</code></td><td>Le début et la fin du texte, ou de chaque ligne avec le drapeau m</td></tr>
    </tbody>
</table>
