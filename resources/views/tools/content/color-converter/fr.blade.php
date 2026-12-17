{{-- color-converter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir des couleurs entre HEX, RGB, HSL et OKLCH</h2>
<p>Collez une couleur dans n'importe quel format CSS courant et obtenez-la dans tous les autres, avec un aperçu pour la vérifier. Pratique quand une maquette, une charte graphique et votre CSS utilisent chacun un format différent.</p>

<h2>Que permet ce convertisseur de couleurs ?</h2>
<ul>
    <li>Saisissez une couleur en HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL ou OKLCH.</li>
    <li>Conservez la transparence : les couleurs avec canal alpha, comme <code>#3b82f680</code>, la gardent dans tous les formats.</li>
    <li>Copiez le résultat dans la syntaxe de couleur CSS moderne.</li>
</ul>

<h2>Comment convertir une couleur</h2>
<ol>
    <li>Collez une couleur dans le panneau Entrée.</li>
    <li>Vérifiez l'aperçu, puis copiez le format voulu depuis le panneau Sortie.</li>
</ol>

<h2>Quel format de couleur choisir ?</h2>
<table>
    <thead><tr><th>Format</th><th>Idéal pour</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>La forme la plus courte, prise en charge partout</td></tr>
        <tr><td>RGB</td><td>Travailler directement sur les canaux rouge, vert et bleu</td></tr>
        <tr><td>HSL</td><td>Éclaircir, assombrir ou désaturer une couleur à la main</td></tr>
        <tr><td>OKLCH</td><td>Les palettes de couleurs où des écarts de luminosité égaux paraissent égaux à l'œil</td></tr>
    </tbody>
</table>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
