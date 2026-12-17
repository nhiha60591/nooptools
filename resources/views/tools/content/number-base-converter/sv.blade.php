{{-- number-base-converter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera mellan hexadecimal, decimal, binär och oktal</h2>
<p>Skriv in ett tal i valfri bas och se det i alla fyra på en gång. Det är praktiskt för färgkoder, bitflaggor, minnesadresser och filrättigheter.</p>

<h2>Vad kan du göra med omvandlaren?</h2>
<ul>
    <li>Konvertera hex till decimal, decimal till hex, binär till decimal och mer i ett steg.</li>
    <li>Använd prefix som <code>0x</code>, <code>0b</code> och <code>0o</code>, eller välj indatabas själv.</li>
    <li>Konvertera många tal samtidigt, ett per rad.</li>
    <li>Arbeta med mycket stora och negativa tal utan att förlora siffror.</li>
    <li>Läs binära tal enkelt: de är grupperade i block om fyra bitar.</li>
</ul>

<h2>Så konverterar du ett tal</h2>
<ol>
    <li>Skriv eller klistra in tal i indatarutan, ett per rad.</li>
    <li>Låt Från stå på Identifiera automatiskt, eller välj basen du skrev i.</li>
    <li>Kopiera resultatet för den bas du behöver.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
