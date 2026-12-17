{{-- excel-to-html page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gör om kalkylbladsceller till en HTML-tabell</h2>
<p>Kopiera ett område från Excel, Google Sheets eller Numbers och klistra in det här. Du får en ren HTML-tabell som du kan lägga in på en sida, i ett e-postmeddelande eller i ett CMS, tillsammans med en förhandsvisning av hur den ser ut.</p>

<h2>Vad kan du göra med konverteraren?</h2>
<ul>
    <li>Klistra in celler direkt från ett kalkylblad (tabbseparerade) eller använd CSV.</li>
    <li>Använd första raden som rubrik med <code>&lt;th&gt;</code>-celler, eller stäng av det.</li>
    <li>Behåll radbrytningar i celler som <code>&lt;br&gt;</code>.</li>
    <li>Få säker utdata: specialtecken escapas.</li>
</ul>

<h2>Så här konverterar du Excel till HTML</h2>
<ol>
    <li>Markera cellerna i ditt kalkylblad och kopiera dem.</li>
    <li>Klistra in dem i rutan Indata.</li>
    <li>Välj om första raden ska vara en rubrik.</li>
    <li>Kopiera HTML-koden eller ladda ner den som en fil.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
