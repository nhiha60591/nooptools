{{-- yaml-formatter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Rendezett YAML, amiben megbízhat</h2>
<p>A YAML a behúzásra épül, ezért egyetlen rossz szóköz is tönkreteheti a konfigurációs fájlt. Ez az eszköz ellenőrzi a fájlt, és egységes behúzással írja vissza, anélkül hogy bármelyik értéket megváltoztatná.</p>

<h2>Hogyan formázzunk YAML-t?</h2>
<ol>
    <li>Illessze be a YAML-t, vagy nyisson meg egy fájlt.</li>
    <li>Válasszon 2 vagy 4 szóközt.</li>
    <li>Kapcsolja be a <strong>Kulcsok rendezése</strong> beállítást, ha betűrendben szeretné látni a kulcsokat.</li>
    <li>Másolja ki vagy töltse le az eredményt. Ha hiba van a fájlban, megjelenik a hibás sor és oszlop száma.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />

<h2>Gyakori YAML-hibák</h2>
<ul>
    <li>Tabulátor használata szóköz helyett</li>
    <li>A kettőspont utáni szóköz kihagyása, például <code>name:Demo</code></li>
    <li>Egy olyan verziószám, mint az <code>1.10</code>, idézőjel nélkül, amelyet sok program az 1.1 számként olvas be</li>
</ul>
