{{-- xml-formatter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML formatteren en valideren</h2>
<p>Zet XML die op één regel staat om in een overzichtelijke, ingesprongen boomstructuur. Handig voor API-responses, SOAP-berichten, sitemaps, RSS-feeds, Android-layouts of Maven-bestanden.</p>

<h2>Wat kun je doen met deze XML formatter?</h2>
<ul>
    <li>Geneste elementen inspringen met 2 spaties, 4 spaties of tabs.</li>
    <li>Korte elementen zoals <code>&lt;name&gt;Ada&lt;/name&gt;</code> op één regel houden.</li>
    <li>Commentaar, CDATA-secties en de XML-declaratie behouden.</li>
    <li>Controleren of de XML goed gevormd is. Fouten tonen de regel en kolom.</li>
    <li>Het resultaat downloaden als <code>.xml</code>-bestand.</li>
</ul>

<h2>XML formatteren</h2>
<ol>
    <li>Plak je XML in het invoervenster, of klik op Bestand openen.</li>
    <li>Kies de inspringing.</li>
    <li>Kopieer de geformatteerde XML of download deze.</li>
</ol>

<h2>Kort over goed gevormde XML</h2>
<p>Goed gevormde XML heeft precies één root-element, sluit elke tag af, nest tags zonder elkaar te overlappen en zet attribuutwaarden tussen aanhalingstekens. De tekens <code>&lt;</code> en <code>&amp;</code> moeten binnen tekst worden geschreven als <code>&amp;lt;</code> en <code>&amp;amp;</code>.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
