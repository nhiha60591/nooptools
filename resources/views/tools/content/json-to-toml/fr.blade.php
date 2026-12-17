{{-- json-to-toml page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du JSON en TOML</h2>
<p>Vous avez besoin d'un fichier de configuration en TOML, mais vos données sont en JSON ? Collez-les ici. Les objets imbriqués deviennent des tables TOML et les listes d'objets deviennent des tableaux de tables.</p>

<h2>À quoi sert-il ?</h2>
<ul>
    <li>Transformer les objets imbriqués en <code>[tables]</code>.</li>
    <li>Transformer les listes d'objets en <code>[[arrays of tables]]</code>.</li>
    <li>Ignorer les valeurs null, que TOML ne prend pas en charge.</li>
    <li>Télécharger le résultat sous forme de fichier <code>.toml</code>.</li>
</ul>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Collez un objet JSON dans le panneau Entrée.</li>
    <li>Vérifiez le TOML obtenu.</li>
    <li>Copiez-le ou téléchargez-le.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
