{{-- binary-to-text page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Binär- und ASCII-Codes in Text umwandeln</h2>
<p>Computer speichern Text als Zahlen. Dieses Tool verwandelt diese Zahlen wieder in lesbaren Text oder wandelt Text in Binär-, Hex-, Oktal- oder Dezimalcodes um – für Rätsel, den Unterricht und zum Debuggen.</p>

<h2>Was kannst du mit diesem Konverter machen?</h2>
<ul>
    <li>Binärcode wie <code>01001000 01101001</code> in Text umwandeln.</li>
    <li>ASCII-Codes wie <code>72 101 108 108 111</code> in Wörter verwandeln.</li>
    <li>Text als Binär-, Hex-, Oktal- oder Dezimalcode ausgeben.</li>
    <li>Bytes mit Leerzeichen, Kommas oder ganz ohne Trennzeichen einfügen.</li>
    <li>Jede Sprache und Emojis verwenden: Bytes werden als UTF-8 gelesen.</li>
</ul>

<h2>So wandelst du Binärcode in Text um</h2>
<ol>
    <li>Füge die Codes in das Eingabefeld ein.</li>
    <li>Wähle das Format: Binär, Hex, Dezimal oder Oktal.</li>
    <li>Mit „Tauschen“ wandelst du Text wieder in Codes um.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
