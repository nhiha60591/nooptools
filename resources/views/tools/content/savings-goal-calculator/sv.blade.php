{{-- savings-goal-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Förvandla ett mål till en månadsplan</h2>
<p>Oavsett om det gäller en kontantinsats till ett hus, en bil eller en buffert för oväntade utgifter anger du hur mycket du behöver, vad du redan har sparat, räntan och när du behöver pengarna. Du ser hur mycket du ska lägga undan varje månad för att nå målet.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Ange ditt <strong>Sparmål</strong> och ditt <strong>Nuvarande sparande</strong>.</li>
    <li>Ange den <strong>Årliga räntan</strong> som ditt sparande ger. Använd 0 % för kontanter.</li>
    <li>Ange <strong>Antal år till målet</strong>.</li>
    <li>Läs av den månatliga insättningen. Den uppdateras medan du skriver.</li>
</ol>

<h2>Formeln</h2>
<table>
    <thead>
        <tr><th>Resultat</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Månatlig tillväxt (g)</td><td>1 + ränta ÷ 12</td></tr>
        <tr><td>Återstående behov</td><td>mål − nuvarande sparande × g<sup>n</sup></td></tr>
        <tr><td>Månatlig insättning</td><td>återstående behov × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n är antalet månader. Utan ränta är den månatliga insättningen helt enkelt det som återstår ÷ n.</p>

<h2>Räkneexempel</h2>
<p>För att nå 50 000,00 på 5 år med 5 000,00 sparat och 4 % ränta behöver du sätta in 662,08 i månaden. Du sätter in 39 724,61 och räntan tillför 5 275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Så håller du fast vid planen</h2>
<ul>
    <li><strong>Automatisera.</strong> Ställ in en stående överföring på lönedagen så att pengarna sparas innan du hinner spendera dem.</li>
    <li><strong>Ge det mer tid.</strong> Ett extra år sänker den månatliga insättningen och låter räntan göra mer av jobbet.</li>
    <li><strong>Kontrollera igen.</strong> När din ränta eller ditt sparande ändras anger du de nya siffrorna för att hålla planen på rätt spår.</li>
</ul>
