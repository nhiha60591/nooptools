{{-- xml-formatter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatera och validera XML</h2>
<p>Gör om en enda rad med XML till ett snyggt indraget träd. Använd det för API-svar, SOAP-meddelanden, sitemaps, RSS-flöden, Android-layouter eller Maven-filer.</p>

<h2>Vad kan du göra med XML-formaterare?</h2>
<ul>
    <li>Indrag av kapslade element med 2 mellanslag, 4 mellanslag eller tabbar.</li>
    <li>Behåll korta element som <code>&lt;name&gt;Ada&lt;/name&gt;</code> på en rad.</li>
    <li>Behåll kommentarer, CDATA-sektioner och XML-deklarationen.</li>
    <li>Kontrollera att XML:en är välformad. Fel visar rad och kolumn.</li>
    <li>Ladda ner resultatet som en <code>.xml</code>-fil.</li>
</ul>

<h2>Så formaterar du XML</h2>
<ol>
    <li>Klistra in din XML i fältet Indata, eller klicka på Öppna fil.</li>
    <li>Välj indrag.</li>
    <li>Kopiera den formaterade XML:en eller ladda ner den.</li>
</ol>

<h2>Välformad XML i korthet</h2>
<p>Välformad XML har exakt ett rotelement, stänger varje tagg, kapslar taggar utan att de överlappar varandra och sätter attributvärden inom citattecken. Tecknen <code>&lt;</code> och <code>&amp;</code> måste skrivas som <code>&amp;lt;</code> och <code>&amp;amp;</code> i text.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
