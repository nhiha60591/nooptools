{{-- xml-viewer page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML als boomstructuur verkennen</h2>
<p>Grote XML-bestanden, zoals feeds, SOAP-antwoorden en configuratiebestanden, zijn lastig te lezen als tekst. Plak ze hier om elementen als boom te bekijken, naar elke tag, attribuut of waarde te zoeken en het pad naar een knooppunt te kopiëren.</p>

<h2>Wat kun je doen met deze XML-viewer?</h2>
<ul>
    <li>Elementen openen en sluiten, of alles in één keer uitklappen en inklappen.</li>
    <li>Attributen zien als <code>@name</code>-sleutels naast de onderliggende elementen.</li>
    <li>Tags, attributen en tekst doorzoeken. Overeenkomsten worden gemarkeerd en zichtbaar gemaakt.</li>
    <li>Klik op een knooppunt om het pad te kopiëren, zoals <code>$.catalog.book[0].title</code>.</li>
    <li>Kopieer of download de XML, netjes ingesprongen. Fouten tonen de regel en kolom.</li>
</ul>

<h2>XML bekijken</h2>
<ol>
    <li>Plak XML in het invoervenster, of klik op Bestand openen.</li>
    <li>Blader door de boom rechts en open de knooppunten die je nodig hebt.</li>
    <li>Zoek naar een tag of waarde, of klik op een rij om het pad te zien.</li>
    <li>Kopieer of download de opgemaakte XML.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
