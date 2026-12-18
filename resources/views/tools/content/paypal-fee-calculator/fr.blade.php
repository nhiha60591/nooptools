{{-- paypal-fee-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calculez les frais PayPal dans les deux sens</h2>
<p>Découvrez combien PayPal prélève sur un paiement, ou quel montant demander pour recevoir la somme complète après frais.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Sous <strong>Paramètres</strong>, choisissez un <strong>Mode</strong> : « Frais sur le montant » ou « Montant à demander ».</li>
    <li>Saisissez le <strong>Montant du paiement</strong> ou le <strong>Montant que vous souhaitez recevoir</strong>.</li>
    <li>Choisissez le <strong>Type de paiement</strong> et activez <strong>International</strong> pour les paiements provenant d'un autre pays.</li>
    <li>Consultez les frais ainsi que le montant que vous recevez ou que vous devez demander.</li>
</ol>

<h2>Aperçu des frais PayPal (États-Unis)</h2>
<table>
    <thead>
        <tr><th>Type de paiement</th><th>Frais</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49 % + 0,49</td></tr>
        <tr><td>Paiement par carte</td><td>2,99 % + 0,49</td></tr>
        <tr><td>Biens et services</td><td>2,99 %</td></tr>
        <tr><td>Paiements internationaux</td><td>+1,5 %</td></tr>
    </tbody>
</table>
<p>Les frais de conversion de devise ne sont pas inclus.</p>

<h2>Exemple concret</h2>
<p>Un client paie 100,00 via PayPal Checkout. PayPal prélève 3,98, donc 96,02 arrivent sur votre compte. Pour recevoir les 100,00 complets, demandez plutôt 104,12.</p>
<x-calculator-example :tool="$tool" />
