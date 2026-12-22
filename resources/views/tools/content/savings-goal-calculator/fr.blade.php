{{-- savings-goal-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transformez un objectif en plan d'épargne mensuel</h2>
<p>Qu'il s'agisse d'un apport pour une maison, d'une voiture ou d'une épargne de précaution, indiquez la somme dont vous avez besoin, ce que vous avez déjà épargné, le taux d'intérêt et la date à laquelle vous avez besoin de l'argent. Vous voyez combien mettre de côté chaque mois pour y arriver.</p>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Saisissez votre <strong>Objectif d'épargne</strong> et votre <strong>Épargne actuelle</strong>.</li>
    <li>Saisissez le <strong>Taux d'intérêt annuel</strong> que rapporte votre épargne. Utilisez 0 % pour de l'argent liquide.</li>
    <li>Saisissez les <strong>Années pour atteindre l'objectif</strong>.</li>
    <li>Consultez le versement mensuel. Il se met à jour pendant que vous saisissez.</li>
</ol>

<h2>La formule</h2>
<table>
    <thead>
        <tr><th>Résultat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Croissance mensuelle (g)</td><td>1 + taux ÷ 12</td></tr>
        <tr><td>Reste à épargner</td><td>objectif − épargne actuelle × g<sup>n</sup></td></tr>
        <tr><td>Versement mensuel</td><td>reste à épargner × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n est le nombre de mois. Sans intérêts, le versement mensuel correspond simplement au reste à épargner ÷ n.</p>

<h2>Exemple concret</h2>
<p>Pour atteindre 50 000,00 en 5 ans avec 5 000,00 déjà épargnés à 4 %, vous devez verser 662,08 par mois. Vous versez 39 724,61 et les intérêts ajoutent 5 275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Pour tenir le cap</h2>
<ul>
    <li><strong>Automatisez.</strong> Mettez en place un virement permanent le jour de la paie : l'argent est épargné avant que vous puissiez le dépenser.</li>
    <li><strong>Donnez-vous plus de temps.</strong> Une année de plus réduit le versement mensuel et laisse les intérêts faire une plus grande part du travail.</li>
    <li><strong>Revérifiez.</strong> Quand votre taux ou votre épargne changent, saisissez les nouveaux chiffres pour que votre plan reste sur la bonne voie.</li>
</ul>
