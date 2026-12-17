{{-- xml-viewer page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Utforska XML som ett träd</h2>
<p>Stora XML-filer, till exempel flöden, SOAP-svar och konfigurationsfiler, är svåra att läsa som text. Klistra in dem här för att bläddra bland element i ett träd, söka efter valfri tagg, attribut eller värde och kopiera sökvägen till en nod.</p>

<h2>Vad kan du göra med XML-visaren?</h2>
<ul>
    <li>Öppna och stäng element, eller expandera och fäll ihop allt samtidigt.</li>
    <li>Se attribut som <code>@name</code>-nycklar bredvid underordnade element.</li>
    <li>Sök i taggar, attribut och text. Träffarna markeras och visas.</li>
    <li>Klicka på en nod för att kopiera dess sökväg, till exempel <code>$.catalog.book[0].title</code>.</li>
    <li>Kopiera eller ladda ner XML:en, snyggt indragen. Fel visar rad och kolumn.</li>
</ul>

<h2>Så här visar du XML</h2>
<ol>
    <li>Klistra in XML i panelen Indata, eller klicka på Öppna fil.</li>
    <li>Bläddra i trädet till höger och öppna de noder du behöver.</li>
    <li>Sök efter en tagg eller ett värde, eller klicka på en rad för att se dess sökväg.</li>
    <li>Kopiera eller ladda ner den formaterade XML:en.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
