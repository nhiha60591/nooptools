{{-- speed-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir des unités de vitesse</h2>
<p>Convertissez une limitation de vitesse de km/h en mph, une vitesse du vent de nœuds en m/s, ou une allure de course pour l'entraînement.</p>

<h2>À quoi sert cet outil ?</h2>
<ul>
    <li>Prend en charge les m/s, km/h, mph, nœuds, ft/s et Mach.</li>
    <li>Convertissez plusieurs valeurs à la fois, une par ligne.</li>
    <li>Ajoutez une unité après un nombre, comme <code>20 kn</code>, pour convertir cette ligne à partir de celle-ci.</li>
    <li>Choisissez <em>Toutes les unités</em> pour afficher une valeur dans chaque unité.</li>
</ul>

<h2>Mode d'emploi</h2>
<ol>
    <li>Choisissez l'unité de départ et l'unité d'arrivée.</li>
    <li>Saisissez les valeurs, une par ligne.</li>
    <li>Copiez le résultat, ou utilisez Inverser pour faire la conversion inverse.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
