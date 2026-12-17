{{-- url-encoder page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URL's coderen en decoderen</h2>
<p>URL's mogen maar een beperkte set tekens bevatten. Spaties, accenten en symbolen zoals <code>&amp;</code> of <code>=</code> moeten procentgecodeerd worden, bijvoorbeeld wordt een spatie <code>%20</code>. Gebruik deze tool om waarden voor queryreeksen te coderen, of decodeer een gecodeerde URL om hem te lezen.</p>

<h2>Wat kun je met deze tool doen?</h2>
<ul>
    <li>Codeer een enkele waarde (URL-onderdeel) of een volledige URL.</li>
    <li>Decodeer procentgecodeerde tekst, inclusief <code>+</code> die in formuliergegevens voor spaties wordt gebruikt.</li>
    <li>Codeer of decodeer een lijst: elke regel wordt afzonderlijk verwerkt.</li>
    <li>Klik op Omwisselen om wat je net hebt gedaan ongedaan te maken.</li>
</ul>

<h2>Hoe codeer of decodeer je een URL?</h2>
<ol>
    <li>Plak je tekst of URL in het invoerveld.</li>
    <li>Kies Coderen of Decoderen, en URL-onderdeel of Volledige URL.</li>
    <li>Kopieer het resultaat.</li>
</ol>

<h2>URL-onderdeel of volledige URL?</h2>
<p>Kies <strong>URL-onderdeel</strong> voor een waarde die je binnen een URL plaatst, zoals een zoekterm: hierbij worden alle speciale tekens gecodeerd, inclusief <code>/</code>, <code>?</code> en <code>&amp;</code>. Kies <strong>Volledige URL</strong> voor een compleet adres: hierbij blijven de tekens behouden die de structuur van een URL bepalen, zodat de link nog steeds werkt.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
