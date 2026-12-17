{{-- javascript-validator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kontrollera JavaScript-syntax</h2>
<p>En saknad parentes eller ett saknat kommatecken kan få en hel sida att sluta fungera. Klistra in ett skript, ett utdrag från ett ärende eller en konfigurationsfil skriven i JavaScript, och se exakt var syntaxen går fel.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Kontrollera modern JavaScript, inklusive klasser, async/await, optional chaining och moduler.</li>
    <li>Identifiera moduler (import/export) automatiskt, eller välj Modul eller Skript själv.</li>
    <li>Se radnummer, kolumn och en pekare till felet.</li>
    <li>Var trygg: koden tolkas, den körs aldrig.</li>
</ul>

<h2>Så här använder du det</h2>
<ol>
    <li>Klistra in JavaScript i inmatningsfältet, eller öppna en <code>.js</code>-fil.</li>
    <li>Låt Källtyp stå på Auto, eller välj Modul eller Skript.</li>
    <li>Rätta raden som rapporteras och kontrollera igen.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
