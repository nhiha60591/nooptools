{{-- profit-margin-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marge, taux de marque et prix au même endroit</h2>
<p>Saisissez ce que l'article vous coûte et son prix de vente pour afficher votre bénéfice, votre marge et votre majoration. Vous pouvez aussi partir d'une marge ou d'une majoration cible pour trouver le bon prix.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Sous <strong>Paramètres</strong>, choisissez un <strong>Mode</strong>.</li>
    <li>Saisissez le <strong>Coût</strong> de l'article.</li>
    <li>Saisissez le <strong>Prix de vente</strong>, la <strong>Marge cible</strong> ou la <strong>Majoration cible</strong>, selon le mode.</li>
    <li>Lisez le résultat. Il se met à jour pendant la saisie.</li>
</ol>

<h2>Les formules</h2>
<table>
    <thead>
        <tr><th>Résultat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Bénéfice</td><td>prix − coût</td></tr>
        <tr><td>Marge</td><td>(prix − coût) ÷ prix</td></tr>
        <tr><td>Majoration</td><td>(prix − coût) ÷ coût</td></tr>
        <tr><td>Prix à partir de la marge</td><td>coût ÷ (1 − marge)</td></tr>
        <tr><td>Prix à partir de la majoration</td><td>coût × (1 + majoration)</td></tr>
    </tbody>
</table>

<h2>Exemple concret</h2>
<p>Un article coûte 40,00 et se vend 100,00. Le bénéfice est de 60,00, soit une marge de 60 % et une majoration de 150 %.</p>
<x-calculator-example :tool="$tool" />

<h2>Marge ou taux de marque ?</h2>
<p>Pour un même prix, la marge est toujours inférieure à la majoration. Une majoration de 50 % ne correspond qu'à une marge de 33,33 %, alors assurez-vous de bien savoir de laquelle des deux parle votre objectif de prix.</p>
