{{-- vat-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ajouter la TVA ou la retirer</h2>
<p>Établissez une facture à partir d'un prix HT, ou retrouvez le montant de taxe contenu dans un ticket de caisse. Les mêmes calculs fonctionnent pour la GST et les autres taxes de vente calculées en pourcentage du prix.</p>

<h2>Les formules</h2>
<table>
    <thead>
        <tr><th>Vous connaissez</th><th>Vous voulez</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Prix hors TVA</td><td>Prix TTC</td><td>Prix HT × (1 + taux ÷ 100)</td></tr>
        <tr><td>Prix TTC</td><td>Prix hors TVA</td><td>Total ÷ (1 + taux ÷ 100)</td></tr>
        <tr><td>Prix TTC</td><td>TVA</td><td>Total − prix HT</td></tr>
    </tbody>
</table>

<h2>À propos des arrondis</h2>
<p>La TVA est arrondie à deux décimales. Sur une facture comportant beaucoup de lignes, arrondir chaque ligne peut donner un total qui diffère d'un ou deux centimes par rapport à un arrondi unique effectué à la fin. Appliquez la règle en vigueur dans votre pays.</p>
