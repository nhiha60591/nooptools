{{-- toml-validator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Validera TOML-konfigurationsfiler</h2>
<p>TOML är konfigurationsformatet bakom Cargo, pyproject.toml, Hugo och många andra verktyg. Ett saknat citattecken eller en dubblett av en nyckel kan stoppa en build. Klistra in din fil här för att snabbt hitta problemet.</p>

<h2>Vad kan du göra?</h2>
<ul>
    <li>Kontrollera syntaxen mot TOML 1.0.</li>
    <li>Se exakt rad och kolumn för det första felet.</li>
    <li>Upptäck dubblerade nycklar, felaktiga datum och oavslutade strängar eller arrayer.</li>
    <li>Få antal tabeller och nycklar när filen är giltig.</li>
</ul>

<h2>Så här används verktyget</h2>
<ol>
    <li>Klistra in TOML i indatarutan, eller öppna en <code>.toml</code>-fil.</li>
    <li>Läs resultatet: giltig, eller felet med dess rad och kolumn.</li>
    <li>Rätta raden och kontrollera igen.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
