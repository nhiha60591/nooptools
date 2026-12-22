{{-- roi-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Var det värt det?</h2>
<p>Avkastning på investering (ROI) visar hur mycket en investering gav jämfört med vad den kostade. Ange vad du satte in och vad du fick tillbaka för att se vinsten, ROI och multipeln på insatt kapital. Lägg till hur länge du höll investeringen för att se den årliga ROI:n, så att du kan jämföra investeringar med olika lång innehavstid.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Ange <strong>Investerat belopp</strong>, inklusive avgifter.</li>
    <li>Ange <strong>Återfått belopp</strong>: försäljningspriset eller dagens värde, plus eventuell avkastning som investeringen har betalat ut.</li>
    <li>Ange eventuellt <strong>Antal år innehav</strong>.</li>
    <li>Läs av resultatet. Det uppdateras medan du skriver.</li>
</ol>

<h2>Formlerna</h2>
<table>
    <thead>
        <tr><th>Resultat</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Vinst</td><td>återfått − investerat</td></tr>
        <tr><td>ROI</td><td>(återfått − investerat) ÷ investerat</td></tr>
        <tr><td>Årlig ROI</td><td>(återfått ÷ investerat)<sup>1 ÷ år</sup> − 1</td></tr>
        <tr><td>Multipel på insatt kapital</td><td>återfått ÷ investerat</td></tr>
    </tbody>
</table>

<h2>Räkneexempel</h2>
<p>Du investerar 10 000,00 och får tillbaka 15 000,00 efter 3 år. Vinsten är 5 000,00, vilket motsvarar en ROI på 50 %, eller 14,47 % per år som årlig ROI.</p>
<x-calculator-example :tool="$tool" />

<h2>Därför är årlig ROI viktig</h2>
<p>En avkastning på 50 % låter bättre än 30 %, men inte om den tog tio år i stället för två. Årlig ROI sätter båda på samma årliga skala: 50 % på 10 år blir ungefär 4,1 % per år, medan 30 % på 2 år blir ungefär 14 % per år.</p>
