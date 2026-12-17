{{-- toml-to-json page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera TOML till JSON</h2>
<p>Läs en TOML-konfiguration från kod som bara förstår JSON, eller granska en Cargo.toml eller pyproject.toml som vanlig data. Klistra in TOML och få formaterad JSON.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Konvertera tabeller, kapslade tabeller och arrayer av tabeller.</li>
    <li>Gör om TOML-datum och -tider till ISO 8601-strängar.</li>
    <li>Se fel med rad och kolumn.</li>
    <li>Välj 2 mellanslag, 4 mellanslag eller tabbar för JSON:en.</li>
</ul>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Klistra in TOML i indatafönstret, eller öppna en <code>.toml</code>-fil.</li>
    <li>Välj indrag.</li>
    <li>Kopiera JSON:en eller ladda ner den.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
