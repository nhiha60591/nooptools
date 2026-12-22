{{-- compound-interest-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Regardez votre argent fructifier</h2>
<p>Saisissez un montant de départ, la somme que vous ajoutez chaque mois, le taux d'intérêt et le nombre d'années d'épargne. Vous obtenez le solde final, la part qui correspond aux intérêts et le taux annuel effectif selon la capitalisation choisie.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Saisissez le <strong>Montant de départ</strong> et le <strong>Versement mensuel</strong>.</li>
    <li>Saisissez le <strong>Taux d'intérêt annuel</strong> et le nombre d'<strong>Années</strong>.</li>
    <li>Dans <strong>Paramètres</strong>, choisissez la fréquence de capitalisation des intérêts.</li>
    <li>Lisez le résultat. Il se met à jour pendant la saisie.</li>
</ol>

<h2>La formule</h2>
<table>
    <thead>
        <tr><th>Résultat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Croissance mensuelle (g)</td><td>(1 + taux ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Solde final</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Taux annuel effectif</td><td>(1 + taux ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Intérêts gagnés</td><td>solde final − P − C × n</td></tr>
    </tbody>
</table>
<p>P est le montant de départ, C le versement mensuel, n le nombre de mois et k le nombre de capitalisations des intérêts par an (1, 4, 12 ou 365).</p>

<h2>Exemple concret</h2>
<p>Avec 10 000,00 au départ et 200,00 ajoutés chaque mois à 7 % capitalisés mensuellement, vous obtenez 54 713,58 au bout de 10 ans. Vous avez versé 34 000,00, donc 20 713,58 correspondent aux intérêts.</p>
<x-calculator-example :tool="$tool" />

<h2>Le temps fait le gros du travail</h2>
<p>Les intérêts rapportent eux-mêmes des intérêts : la croissance s'accélère donc plus vous attendez. Avec les chiffres ci-dessus, 20 ans au lieu de 10 font plus que doubler le résultat, alors que vous ne versez que 24 000,00 de plus. Commencer tôt compte plus que la fréquence de capitalisation.</p>
