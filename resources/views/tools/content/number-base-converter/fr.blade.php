{{-- number-base-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir entre hexadécimal, décimal, binaire et octal</h2>
<p>Saisissez un nombre dans n'importe quelle base et voyez-le dans les quatre bases à la fois. Pratique pour les codes couleur, les indicateurs binaires (bit flags), les adresses mémoire et les permissions de fichiers.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Convertir de l'hexadécimal en décimal, du décimal en hexadécimal, du binaire en décimal et plus encore, en une seule étape.</li>
    <li>Utiliser des préfixes comme <code>0x</code>, <code>0b</code> et <code>0o</code>, ou choisir vous-même la base d'entrée.</li>
    <li>Convertir plusieurs nombres à la fois, un par ligne.</li>
    <li>Travailler avec des nombres très grands et négatifs sans perdre de chiffres.</li>
    <li>Lire facilement le binaire : il est regroupé par blocs de quatre bits.</li>
</ul>

<h2>Comment convertir un nombre</h2>
<ol>
    <li>Saisissez ou collez des nombres dans le volet Entrée, un par ligne.</li>
    <li>Laissez « De » sur Détection automatique, ou choisissez la base que vous avez saisie.</li>
    <li>Copiez le résultat dans la base dont vous avez besoin.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
