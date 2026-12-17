{{-- url-encoder page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encoder et décoder des URL</h2>
<p>Les URL ne peuvent contenir qu'un nombre limité de caractères. Les espaces, les accents et les symboles comme <code>&amp;</code> ou <code>=</code> doivent être encodés en pourcentage : par exemple, une espace devient <code>%20</code>. Utilisez cet outil pour encoder des valeurs destinées à une chaîne de requête, ou pour décoder une URL encodée afin de la lire.</p>

<h2>Que pouvez-vous faire avec cet outil ?</h2>
<ul>
    <li>Encoder une seule valeur (composant d'URL) ou une URL complète.</li>
    <li>Décoder du texte encodé en pourcentage, y compris le <code>+</code> utilisé pour les espaces dans les données de formulaire.</li>
    <li>Encoder ou décoder une liste : chaque ligne est traitée séparément.</li>
    <li>Cliquez sur Inverser pour annuler ce que vous venez de faire.</li>
</ul>

<h2>Comment encoder ou décoder une URL</h2>
<ol>
    <li>Collez votre texte ou votre URL dans le volet Entrée.</li>
    <li>Choisissez Encoder ou Décoder, puis Composant d'URL ou URL complète.</li>
    <li>Copiez le résultat.</li>
</ol>

<h2>Composant d'URL ou URL complète ?</h2>
<p>Choisissez <strong>Composant d'URL</strong> pour une valeur à insérer dans une URL, comme un terme de recherche : tous les caractères spéciaux sont encodés, y compris <code>/</code>, <code>?</code> et <code>&amp;</code>. Choisissez <strong>URL complète</strong> pour une adresse entière : les caractères qui structurent l'URL sont conservés, pour que le lien fonctionne toujours.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
