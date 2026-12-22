{{-- mortgage-calculator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Votre mensualité de logement complète</h2>
<p>Une mensualité de prêt immobilier ne se limite pas au remboursement du crédit. Saisissez le prix du bien, votre apport, le taux d'intérêt et la durée, puis ajoutez la taxe foncière, l'assurance habitation et les charges de copropriété pour voir ce que vous paierez réellement chaque mois.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Saisissez le <strong>Prix du bien</strong> et votre <strong>Apport</strong> en pourcentage de ce prix.</li>
    <li>Saisissez le <strong>Taux d'intérêt annuel</strong> et la <strong>Durée du prêt</strong> en années.</li>
    <li>Saisissez la <strong>Taxe foncière</strong> et l'<strong>Assurance habitation</strong> annuelles, ainsi que les éventuelles <strong>Charges de copropriété</strong> mensuelles. Laissez-les à 0 pour afficher uniquement le capital et les intérêts.</li>
    <li>Consultez le résultat. Il se met à jour au fur et à mesure de la saisie.</li>
</ol>

<h2>La formule</h2>
<table>
    <thead>
        <tr><th>Résultat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Montant du prêt (P)</td><td>prix du bien − apport</td></tr>
        <tr><td>Capital et intérêts</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Mensualité</td><td>capital et intérêts + (taxe foncière + assurance) ÷ 12 + charges de copropriété</td></tr>
        <tr><td>Total des intérêts</td><td>capital et intérêts × n − P</td></tr>
    </tbody>
</table>
<p>r est le taux mensuel (taux annuel ÷ 12) et n le nombre de mensualités (années × 12).</p>

<h2>Exemple concret</h2>
<p>Un bien de 400 000,00 avec 20 % d'apport donne un prêt de 320 000,00. À 6,5 % sur 30 ans, le capital et les intérêts s'élèvent à 2 022,62 par mois. Avec 4 800,00 de taxe foncière et 1 500,00 d'assurance par an, la mensualité totale est de 2 547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Avant de faire votre demande</h2>
<ul>
    <li><strong>Assurance PMI.</strong> Avec moins de 20 % d'apport, les prêteurs ajoutent souvent une assurance prêt immobilier privée (PMI). Ajoutez son coût annuel au champ de l'assurance.</li>
    <li><strong>Frais de clôture.</strong> Les frais à la signature représentent généralement 2 à 5 % du prêt et ne font pas partie de la mensualité.</li>
    <li><strong>Durée.</strong> Un prêt sur 15 ans a une mensualité plus élevée qu'un prêt sur 30 ans, mais un total d'intérêts bien inférieur.</li>
</ul>
