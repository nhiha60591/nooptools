{{-- temperature-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir des températures</h2>
<p>Consultez la météo d'un autre pays, réglez votre four d'après une recette étrangère ou travaillez en Kelvin pour un cours de sciences.</p>

<h2>Que pouvez-vous faire avec cet outil ?</h2>
<ul>
    <li>Prend en charge les degrés Celsius, Fahrenheit, Kelvin et Rankine, y compris les valeurs négatives.</li>
    <li>Convertissez plusieurs valeurs à la fois, une par ligne.</li>
    <li>Ajoutez une unité après un nombre, par exemple <code>300 K</code>, pour convertir cette ligne à partir de cette unité.</li>
    <li>Choisissez <em>Toutes les unités</em> pour afficher une valeur dans chaque unité.</li>
</ul>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Choisissez l'unité de départ et l'unité d'arrivée.</li>
    <li>Saisissez les valeurs, une par ligne.</li>
    <li>Copiez le résultat, ou utilisez Inverser pour faire la conversion dans l'autre sens.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
