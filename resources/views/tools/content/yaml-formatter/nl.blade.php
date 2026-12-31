{{-- yaml-formatter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nette YAML waarop je kunt vertrouwen</h2>
<p>YAML draait op inspringing, dus één verkeerde spatie kan een configuratiebestand breken. Deze tool controleert het bestand en schrijft het terug met gelijkmatige inspringing, zonder een waarde te wijzigen.</p>

<h2>YAML formatteren</h2>
<ol>
    <li>Plak je YAML of open een bestand.</li>
    <li>Kies 2 of 4 spaties.</li>
    <li>Zet <strong>Sleutels sorteren</strong> aan als je de sleutels op alfabetische volgorde wilt.</li>
    <li>Kopieer of download het resultaat. Als het bestand een fout bevat, zie je de regel en kolom ervan.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

<h2>Veelgemaakte YAML-fouten</h2>
<ul>
    <li>Tabs gebruiken in plaats van spaties</li>
    <li>De spatie na een dubbele punt weglaten, zoals in <code>name:Demo</code></li>
    <li>Een versienummer zoals <code>1.10</code> zonder aanhalingstekens schrijven, waardoor veel programma's het lezen als het getal 1,1</li>
</ul>
