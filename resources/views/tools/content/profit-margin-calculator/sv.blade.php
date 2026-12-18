{{-- profit-margin-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marginal, pålägg och pris på ett ställe</h2>
<p>Ange vad en vara kostar dig och vad du säljer den för, så ser du vinst, marginal och pålägg. Eller utgå från en målmarginal eller ett målpålägg för att få fram rätt pris.</p>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Välj ett <strong>läge</strong> under <strong>Inställningar</strong>.</li>
    <li>Ange varans <strong>Kostnad</strong>.</li>
    <li>Ange <strong>Försäljningspris</strong>, <strong>Målmarginal</strong> eller <strong>Målpålägg</strong>, beroende på läge.</li>
    <li>Läs av resultatet. Det uppdateras medan du skriver.</li>
</ol>

<h2>Formlerna</h2>
<table>
    <thead>
        <tr><th>Resultat</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Vinst</td><td>pris − kostnad</td></tr>
        <tr><td>Marginal</td><td>(pris − kostnad) ÷ pris</td></tr>
        <tr><td>Pålägg</td><td>(pris − kostnad) ÷ kostnad</td></tr>
        <tr><td>Pris utifrån marginal</td><td>kostnad ÷ (1 − marginal)</td></tr>
        <tr><td>Pris utifrån pålägg</td><td>kostnad × (1 + pålägg)</td></tr>
    </tbody>
</table>

<h2>Räkneexempel</h2>
<p>En vara kostar 40,00 och säljs för 100,00. Vinsten är 60,00, vilket ger 60 % marginal och 150 % pålägg.</p>
<x-calculator-example :tool="$tool" />

<h2>Marginal eller pålägg?</h2>
<p>Marginalen är alltid lägre än pålägget för samma pris. Ett pålägg på 50 % motsvarar bara en marginal på 33,33 %, så se till att du vet vilket av dem ett prismål avser.</p>
