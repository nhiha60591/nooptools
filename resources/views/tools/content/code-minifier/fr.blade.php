{{-- code-minifier page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Des fichiers plus légers, des pages plus rapides</h2>
<p>Les commentaires et l'indentation aident les développeurs à lire le code, mais les navigateurs n'en ont pas besoin. Les supprimer réduit la taille des fichiers, et donc la quantité de données à télécharger.</p>

<h2>Comment minifier du code</h2>
<ol>
    <li>Choisissez HTML, CSS ou JavaScript.</li>
    <li>Collez votre code ou ouvrez un fichier.</li>
    <li>Copiez ou téléchargez le résultat. Les tailles sont affichées sous chaque volet.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />

<h2>Ce qui est conservé</h2>
<ul>
    <li>Le texte à l'intérieur de <code>&lt;pre&gt;</code> et <code>&lt;textarea&gt;</code>, où les espaces sont visibles</li>
    <li>Les commentaires de licence qui commencent par <code>/*!</code></li>
    <li>Les styles et les scripts présents dans une page HTML, qui sont eux aussi minifiés</li>
</ul>
