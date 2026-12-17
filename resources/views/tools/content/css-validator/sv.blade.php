{{-- css-validator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kontrollera din CSS efter fel</h2>
<p>Ett stavfel i en egenskap eller ett felaktigt värde gör att webbläsaren tyst hoppar över raden. Den här validerare listar varje problem med radnummer, så att du kan åtgärda det innan det når produktion.</p>

<h2>Vad kontrollerar CSS-validerare?</h2>
<ul>
    <li>Okända egenskaper, till exempel <code>colr</code> i stället för <code>color</code>.</li>
    <li>Ogiltiga värden, till exempel <code>width: 10 px</code> eller för många värden för <code>margin</code>.</li>
    <li>Ogiltiga selektorer och regler utan selektor.</li>
    <li>Saknade eller extra klammerparenteser, samt okända at-regler.</li>
    <li>Modern CSS: egna egenskaper, nästling, <code>@layer</code>, <code>@container</code> med mera.</li>
</ul>

<h2>Så validerar du CSS</h2>
<ol>
    <li>Klistra in din stilmall i indatafältet, eller öppna en <code>.css</code>-fil.</li>
    <li>Läs rapporten: varje problem visar sitt radnummer.</li>
    <li>Rätta raderna i din editor och klistra in igen för att bekräfta.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
