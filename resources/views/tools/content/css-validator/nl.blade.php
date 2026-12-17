{{-- css-validator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Controleer je CSS op fouten</h2>
<p>Een typfout in een eigenschapsnaam of een verkeerde waarde zorgt ervoor dat de browser die regel stilzwijgend overslaat. Deze validator toont elk probleem met het regelnummer, zodat je het kunt oplossen voordat het live gaat.</p>

<h2>Wat controleert de CSS-validator?</h2>
<ul>
    <li>Onbekende eigenschappen, zoals <code>colr</code> in plaats van <code>color</code>.</li>
    <li>Ongeldige waarden, zoals <code>width: 10 px</code> of te veel waarden voor <code>margin</code>.</li>
    <li>Ongeldige selectors en regels zonder selector.</li>
    <li>Ontbrekende of extra accolades, en onbekende at-regels.</li>
    <li>Moderne CSS: custom properties, nesting, <code>@layer</code>, <code>@container</code> en meer.</li>
</ul>

<h2>Zo valideer je CSS</h2>
<ol>
    <li>Plak je stylesheet in het invoerveld, of open een <code>.css</code>-bestand.</li>
    <li>Lees het rapport: bij elk probleem staat het regelnummer.</li>
    <li>Los de regels op in je editor en plak de code opnieuw om het te controleren.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
