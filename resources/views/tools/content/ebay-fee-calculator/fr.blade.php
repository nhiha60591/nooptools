{{-- ebay-fee-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calculez vos frais eBay et votre bénéfice</h2>
<p>eBay prélève des frais de valeur finale sur l'ensemble de la commande, de petits frais par commande et, si vous promouvez une annonce, des frais de publicité. Saisissez une vente pour voir tous les frais et ce qu'il vous reste.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Saisissez le <strong>Prix de l'article</strong> et les <strong>Frais de port facturés</strong> à l'acheteur.</li>
    <li>Saisissez <strong>Vos coûts</strong> pour l'article, l'emballage et l'affranchissement.</li>
    <li>Sous <strong>Paramètres</strong>, vérifiez les <strong>Frais de valeur finale (%)</strong> de votre catégorie et indiquez votre <strong>Taux de publicité Promoted (%)</strong>, ou 0 si vous ne faites pas de publicité.</li>
    <li>Consultez le résultat. Il se met à jour au fur et à mesure de votre saisie.</li>
</ol>

<h2>Les frais eBay en un coup d'œil (États-Unis)</h2>
<table>
    <thead>
        <tr><th>Frais</th><th>Taux</th><th>Appliqué sur</th></tr>
    </thead>
    <tbody>
        <tr><td>Frais de valeur finale, la plupart des catégories</td><td>13,6 %</td><td>Prix de l'article + frais de port, jusqu'à 7 500</td></tr>
        <tr><td>Frais de valeur finale au-delà de 7 500</td><td>2,35 %</td><td>La partie au-delà de 7 500</td></tr>
        <tr><td>Frais par commande</td><td>0,30, ou 0,40 au-delà de 10</td><td>Chaque commande</td></tr>
        <tr><td>Promoted Listings</td><td>Votre taux de publicité</td><td>Commandes issues d'une annonce promue</td></tr>
    </tbody>
</table>
<p>eBay applique aussi les frais de valeur finale sur la taxe de vente, qui n'est pas prise en compte ici. Les boutiques et les vendeurs très bien notés peuvent bénéficier de taux réduits.</p>

<h2>Exemple concret</h2>
<p>Un article se vend 50,00 plus 10,00 de frais de port et vous coûte 20,00. Les frais de valeur finale s'élèvent à 8,16 et les frais par commande à 0,40, ce qui laisse un bénéfice de 31,44.</p>
<x-calculator-example :tool="$tool" />

<h2>Astuces pour garder plus de chaque vente</h2>
<ul>
    <li>eBay applique ses frais sur les frais de port : facturez donc le coût réel de l'envoi.</li>
    <li>Vérifiez le taux de votre catégorie. Certains sont plus bas ou plus élevés que 13,6 %.</li>
    <li>Testez différents taux de publicité pour voir quel budget de promotion vous pouvez vous permettre.</li>
</ul>
