{{-- roi-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cela en valait-il la peine ?</h2>
<p>Le retour sur investissement (ROI) indique combien un investissement a rapporté par rapport à ce qu'il a coûté. Saisissez le montant investi et le montant récupéré pour obtenir le gain, le ROI et le multiple du capital. Ajoutez la durée de détention pour obtenir le ROI annualisé et comparer des investissements de durées différentes.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Saisissez le <strong>Montant investi</strong>, frais inclus.</li>
    <li>Saisissez le <strong>Montant récupéré</strong> : le prix de vente ou la valeur actuelle, plus les revenus éventuellement versés.</li>
    <li>Si vous le souhaitez, saisissez les <strong>Années de détention</strong>.</li>
    <li>Consultez le résultat. Il se met à jour pendant la saisie.</li>
</ol>

<h2>Les formules</h2>
<table>
    <thead>
        <tr><th>Résultat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Gain</td><td>récupéré − investi</td></tr>
        <tr><td>ROI</td><td>(récupéré − investi) ÷ investi</td></tr>
        <tr><td>ROI annualisé</td><td>(récupéré ÷ investi)<sup>1 ÷ années</sup> − 1</td></tr>
        <tr><td>Multiple du capital</td><td>récupéré ÷ investi</td></tr>
    </tbody>
</table>

<h2>Exemple concret</h2>
<p>Vous investissez 10 000,00 et récupérez 15 000,00 au bout de 3 ans. Le gain est de 5 000,00, soit un ROI de 50 %, ce qui représente 14,47 % par an en ROI annualisé.</p>
<x-calculator-example :tool="$tool" />

<h2>Pourquoi le ROI annualisé est important</h2>
<p>Un rendement de 50 % semble meilleur qu'un rendement de 30 %, mais pas s'il a fallu dix ans au lieu de deux. Le ROI annualisé ramène les deux à la même échelle annuelle : 50 % sur 10 ans représentent environ 4,1 % par an, alors que 30 % sur 2 ans représentent environ 14 % par an.</p>
