{{-- markdown-to-html page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du Markdown en HTML</h2>
<p>Rédigez en Markdown et obtenez un HTML propre à coller dans un CMS, un modèle d’e-mail ou une page web. Un aperçu en direct montre le rendu du résultat pendant que vous tapez.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Convertir du Markdown au format GitHub : titres, listes, liens, images, tableaux, listes de tâches et blocs de code délimités.</li>
    <li>Voir un aperçu en direct du HTML rendu sous l’éditeur.</li>
    <li>Ouvrir un fichier <code>.md</code> et télécharger le résultat sous forme de fichier <code>.html</code>.</li>
</ul>

<h2>Comment convertir du Markdown en HTML</h2>
<ol>
    <li>Tapez ou collez du Markdown dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Vérifiez le résultat dans l’Aperçu.</li>
    <li>Copiez le HTML ou téléchargez-le.</li>
</ol>

<h2>Aide-mémoire Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Besoin de la conversion inverse ? Utilisez le <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">convertisseur HTML vers Markdown</a>.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
