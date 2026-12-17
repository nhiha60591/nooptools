{{-- json-multiline-string page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lägg flerradig text i JSON</h2>
<p>Mallar, SQL-frågor, e-posttexter och prompter behöver ofta ligga inuti ett JSON-värde. JSON tillåter inte radbrytningar i strängar, så de måste escapas. Klistra in texten och få en giltig JSON-sträng.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Escapa radbrytningar, tabbar, citattecken och bakstreck.</li>
    <li>Välj om resultatet ska omslutas med citattecken.</li>
    <li>Avkoda en JSON-sträng tillbaka till läsbar text.</li>
    <li>Behåll alla språk och emojis oförändrade.</li>
</ul>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Klistra in din text i indatarutan.</li>
    <li>Välj Koda eller Avkoda.</li>
    <li>Kopiera resultatet till din JSON.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
