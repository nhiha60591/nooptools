{{-- code-minifier page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mindre filer, snabbare sidor</h2>
<p>Kommentarer och indrag gör koden lättare att läsa för människor, men webbläsare behöver dem inte. När de tas bort blir filerna mindre, så det finns mindre att ladda ner.</p>

<h2>Så minifierar du kod</h2>
<ol>
    <li>Välj HTML, CSS eller JavaScript.</li>
    <li>Klistra in din kod eller öppna en fil.</li>
    <li>Kopiera eller ladda ner resultatet. Storlekarna visas under varje ruta.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

<h2>Det som behålls</h2>
<ul>
    <li>Text inuti <code>&lt;pre&gt;</code> och <code>&lt;textarea&gt;</code>, där mellanslag syns</li>
    <li>Licenskommentarer som börjar med <code>/*!</code></li>
    <li>Stilar och skript i en HTML-sida, som också minifieras</li>
</ul>
