{{-- json-to-toml page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON in TOML umwandeln</h2>
<p>Du brauchst eine Konfigurationsdatei in TOML, hast die Daten aber in JSON? Füge sie hier ein. Verschachtelte Objekte werden zu TOML-Tabellen und Listen von Objekten zu Arrays von Tabellen.</p>

<h2>Was kannst du damit machen?</h2>
<ul>
    <li>Verschachtelte Objekte in <code>[tables]</code> umwandeln.</li>
    <li>Listen von Objekten in <code>[[arrays of tables]]</code> umwandeln.</li>
    <li>Null-Werte überspringen, da TOML sie nicht unterstützt.</li>
    <li>Das Ergebnis als <code>.toml</code>-Datei herunterladen.</li>
</ul>

<h2>So funktioniert’s</h2>
<ol>
    <li>Füge ein JSON-Objekt in das Eingabefeld ein.</li>
    <li>Prüfe die TOML-Ausgabe.</li>
    <li>Kopiere sie oder lade sie herunter.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
