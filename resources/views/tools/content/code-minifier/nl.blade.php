{{-- code-minifier page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kleinere bestanden, snellere pagina's</h2>
<p>Opmerkingen en inspringing maken code leesbaarder voor mensen, maar browsers hebben ze niet nodig. Als je ze verwijdert, worden bestanden kleiner en hoeft er minder te worden gedownload.</p>

<h2>Code minifyen</h2>
<ol>
    <li>Kies HTML, CSS of JavaScript.</li>
    <li>Plak je code of open een bestand.</li>
    <li>Kopieer of download het resultaat. De bestandsgroottes zie je onder elk venster.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

<h2>Wat blijft behouden</h2>
<ul>
    <li>Tekst binnen <code>&lt;pre&gt;</code> en <code>&lt;textarea&gt;</code>, waar spaties zichtbaar zijn</li>
    <li>Licentieopmerkingen die beginnen met <code>/*!</code></li>
    <li>Stijlen en scripts binnen een HTML-pagina, die ook worden geminified</li>
</ul>
