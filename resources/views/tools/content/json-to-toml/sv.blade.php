{{-- json-to-toml page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera JSON till TOML</h2>
<p>Behöver du en konfigurationsfil i TOML men har datan i JSON? Klistra in den här. Kapslade objekt blir TOML-tabeller och listor med objekt blir arrayer av tabeller.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Omvandla kapslade objekt till <code>[tables]</code>.</li>
    <li>Omvandla listor med objekt till <code>[[arrays of tables]]</code>.</li>
    <li>Hoppa över null-värden, som TOML inte stöder.</li>
    <li>Ladda ner resultatet som en <code>.toml</code>-fil.</li>
</ul>

<h2>Så här använder du det</h2>
<ol>
    <li>Klistra in ett JSON-objekt i rutan Indata.</li>
    <li>Kontrollera TOML-utdata.</li>
    <li>Kopiera den eller ladda ner den.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
