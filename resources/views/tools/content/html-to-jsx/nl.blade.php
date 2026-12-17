{{-- html-to-jsx page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML omzetten naar JSX voor React</h2>
<p>Markup kopiëren uit een template, een ontwerptool of een oude pagina en in een React-component plakken betekent dat je tientallen attributen met de hand moet aanpassen. Plak de HTML hier en krijg JSX die je meteen in een component kunt zetten.</p>

<h2>Wat kun je ermee doen?</h2>
<ul>
    <li>Attributen hernoemen: <code>class</code> naar <code>className</code>, <code>for</code> naar <code>htmlFor</code>, <code>tabindex</code> naar <code>tabIndex</code> en meer.</li>
    <li>Inline stijlen omzetten naar style-objecten.</li>
    <li>Void-tags zoals <code>&lt;img /&gt;</code> en <code>&lt;input /&gt;</code> zelfsluitend maken.</li>
    <li>Meerdere root-elementen in een fragment plaatsen, of in een volledige component.</li>
</ul>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Plak HTML in het invoerveld.</li>
    <li>Zet Verpakken in component aan als je een kant-en-klare component wilt.</li>
    <li>Kopieer de JSX naar je project.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
