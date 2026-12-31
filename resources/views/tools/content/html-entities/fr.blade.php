{{-- html-entities page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Afficher du code et des symboles en toute sécurité en HTML</h2>
<p>Utilisez cet outil pour insérer un exemple de code dans un article de blog, ou pour nettoyer un texte rempli de codes comme <code>&amp;amp;</code> et <code>&amp;#39;</code>.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />

<h2>Entités courantes</h2>
<table>
    <thead>
        <tr><th>Caractère</th><th>Entité</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Espace insécable</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Faut-il encoder les accents ?</h2>
<p>Pas sur une page classique. Si le fichier est enregistré en UTF-8, les lettres comme é s'affichent correctement telles quelles. Ne les encodez que pour d'anciens systèmes ou des e-mails qui les corrompent.</p>
