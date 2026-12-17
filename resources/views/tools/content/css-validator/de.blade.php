{{-- css-validator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSS auf Fehler prüfen</h2>
<p>Ein Tippfehler im Namen einer Eigenschaft oder ein falscher Wert führt dazu, dass der Browser die Zeile stillschweigend überspringt. Dieser Validator listet jedes Problem mit Zeilennummer auf, damit du es beheben kannst, bevor es live geht.</p>

<h2>Was prüft der CSS-Validator?</h2>
<ul>
    <li>Unbekannte Eigenschaften, etwa <code>colr</code> statt <code>color</code>.</li>
    <li>Ungültige Werte, etwa <code>width: 10 px</code> oder zu viele Werte für <code>margin</code>.</li>
    <li>Ungültige Selektoren und Regeln ohne Selektor.</li>
    <li>Fehlende oder überzählige Klammern sowie unbekannte At-Regeln.</li>
    <li>Modernes CSS: Custom Properties, Verschachtelung, <code>@layer</code>, <code>@container</code> und mehr.</li>
</ul>

<h2>So validierst du CSS</h2>
<ol>
    <li>Füge dein Stylesheet in das Eingabefeld ein oder öffne eine <code>.css</code>-Datei.</li>
    <li>Lies den Bericht: Bei jedem Problem steht die Zeilennummer.</li>
    <li>Korrigiere die Zeilen in deinem Editor und füge den Code erneut ein, um das Ergebnis zu prüfen.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
