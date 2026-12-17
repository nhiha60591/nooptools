{{-- css-validator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vérifiez les erreurs de votre CSS</h2>
<p>Une faute de frappe dans le nom d'une propriété ou une valeur incorrecte suffit pour que le navigateur ignore la ligne sans rien dire. Ce validateur liste chaque problème avec son numéro de ligne, pour que vous puissiez le corriger avant la mise en production.</p>

<h2>Que vérifie le validateur CSS ?</h2>
<ul>
    <li>Les propriétés inconnues, comme <code>colr</code> au lieu de <code>color</code>.</li>
    <li>Les valeurs invalides, comme <code>width: 10 px</code> ou trop de valeurs pour <code>margin</code>.</li>
    <li>Les sélecteurs invalides et les règles sans sélecteur.</li>
    <li>Les accolades manquantes ou en trop, et les règles @ inconnues.</li>
    <li>Le CSS moderne : propriétés personnalisées, imbrication, <code>@layer</code>, <code>@container</code> et plus encore.</li>
</ul>

<h2>Comment valider du CSS</h2>
<ol>
    <li>Collez votre feuille de style dans le panneau Entrée, ou ouvrez un fichier <code>.css</code>.</li>
    <li>Lisez le rapport : chaque problème indique son numéro de ligne.</li>
    <li>Corrigez les lignes dans votre éditeur, puis collez à nouveau le code pour vérifier.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
