{{-- etsy-fee-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Découvrez ce qu'il vous reste après chaque vente Etsy</h2>
<p>Etsy prélève plusieurs petits frais sur chaque commande, et ils s'accumulent vite. Saisissez un produit : le calculateur affiche chaque frais, votre bénéfice, votre marge et le prix le plus bas qui couvre encore vos coûts.</p>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Saisissez le <strong>Prix de l'article</strong> que l'acheteur paie pour le produit.</li>
    <li>Saisissez les <strong>Frais de livraison facturés</strong> à l'acheteur, ou 0 pour une livraison gratuite.</li>
    <li>Saisissez <strong>Vos coûts</strong> : matériaux, emballage et affranchissement que vous payez.</li>
    <li>Dans <strong>Paramètres</strong>, choisissez le <strong>Pays de la boutique</strong> et indiquez si la vente provient d'<strong>Offsite Ads</strong>.</li>
    <li>Consultez votre bénéfice, votre marge, vos frais et votre prix seuil de rentabilité. Les résultats se mettent à jour pendant la saisie.</li>
</ol>

<h2>Les frais Etsy en un coup d'œil</h2>
<table>
    <thead>
        <tr><th>Frais</th><th>Taux</th><th>Appliqué sur</th></tr>
    </thead>
    <tbody>
        <tr><td>Frais de mise en vente</td><td>0,20 USD</td><td>Chaque article vendu</td></tr>
        <tr><td>Frais de transaction</td><td>6,5 %</td><td>Prix de l'article + livraison</td></tr>
        <tr><td>Traitement des paiements (États-Unis, Canada, Australie)</td><td>3 % + 0,25</td><td>Total de la commande</td></tr>
        <tr><td>Traitement des paiements (Royaume-Uni)</td><td>4 % + 0,20</td><td>Total de la commande</td></tr>
        <tr><td>Traitement des paiements (UE)</td><td>4 % + 0,30</td><td>Total de la commande</td></tr>
        <tr><td>Offsite Ads</td><td>15 %, ou 12 % pour les boutiques dépassant 10 000 USD par an</td><td>Commandes issues d'une publicité, plafonné à 100 par commande</td></tr>
    </tbody>
</table>
<p>Les frais d'exploitation réglementaires, la conversion de devises et la taxe sur les ventes ne sont pas inclus.</p>

<h2>Exemple concret</h2>
<p>Une boutique américaine vend un article 25,00 et facture 5,00 de livraison. Les matériaux, l'emballage et l'affranchissement coûtent 12,00. Les frais d'Etsy s'élèvent à 3,30, soit environ 11 % de la commande, ce qui laisse 14,70 de bénéfice.</p>
<x-calculator-example :tool="$tool" />

<h2>Conseils pour garder plus sur chaque vente</h2>
<ul>
    <li>Etsy applique ses frais aussi sur la livraison : indiquez donc l'affranchissement réel dans <strong>Vos coûts</strong>.</li>
    <li>Vérifiez votre marge avec Offsite Ads activé avant de fixer un prix.</li>
    <li>Ne vendez jamais en dessous du prix seuil de rentabilité, sinon chaque vente vous fait perdre de l'argent.</li>
</ul>
