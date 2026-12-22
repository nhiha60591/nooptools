{{-- loan-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ce que coûte vraiment un prêt</h2>
<p>Saisissez le montant emprunté, le taux d'intérêt annuel et la durée dont vous disposez pour le rembourser. Vous voyez la mensualité, le total des intérêts, le total payé et la date de fin du prêt. Ajoutez un versement mensuel supplémentaire pour voir de combien vous terminez plus tôt et combien d'intérêts vous économisez.</p>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Saisissez le <strong>Montant du prêt</strong>.</li>
    <li>Saisissez le <strong>Taux d'intérêt annuel</strong> indiqué dans votre offre de prêt.</li>
    <li>Sous <strong>Paramètres</strong>, choisissez si la durée est en années ou en mois, puis saisissez la <strong>Durée du prêt</strong>.</li>
    <li>Si vous le souhaitez, saisissez un <strong>Versement mensuel supplémentaire</strong>.</li>
    <li>Consultez le résultat. Il se met à jour pendant que vous tapez.</li>
</ol>

<h2>La formule</h2>
<table>
    <thead>
        <tr><th>Résultat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Taux mensuel (r)</td><td>taux annuel ÷ 12</td></tr>
        <tr><td>Mensualité</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Total payé</td><td>mensualité × n</td></tr>
        <tr><td>Total des intérêts</td><td>total payé − P</td></tr>
    </tbody>
</table>
<p>P est le montant du prêt et n le nombre de mensualités. Avec des versements supplémentaires, le prêt est remboursé mois par mois : les intérêts de chaque mois sont calculés sur le capital restant dû, et le reste de la mensualité réduit ce capital.</p>

<h2>Exemple détaillé</h2>
<p>Un prêt de 20 000,00 à 6,5 % par an sur 5 ans a une mensualité de 391,32. Sur 60 mensualités, vous payez 23 479,38, dont 3 479,38 d'intérêts.</p>
<x-calculator-example :tool="$tool" />

<h2>Comment payer moins d'intérêts</h2>
<ul>
    <li><strong>Versez un supplément chaque mois.</strong> Dans l'exemple ci-dessus, 100,00 de plus par mois mettent fin au prêt 13 mois plus tôt et font économiser 823,87 d'intérêts.</li>
    <li><strong>Choisissez une durée plus courte.</strong> La mensualité est plus élevée, mais les intérêts ont moins de temps pour s'accumuler.</li>
    <li><strong>Comparez les taux.</strong> Même un demi-point de pourcentage change vraiment la donne sur un prêt important ou long.</li>
</ul>
<p>Vérifiez auprès de votre prêteur que les versements supplémentaires sont bien affectés au capital et qu'il n'y a pas de frais de remboursement anticipé.</p>
