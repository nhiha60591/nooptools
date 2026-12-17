{{-- json-to-jsonl page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zwischen JSON und JSON Lines umwandeln</h2>
<p>Viele Tools, von BigQuery und Elasticsearch bis zum Fine-Tuning bei OpenAI, erwarten einen JSON-Datensatz pro Zeile. Wandle ein JSON-Array in JSONL um oder JSONL zurück in ein gut lesbares Array.</p>

<h2>Was kannst du damit machen?</h2>
<ul>
    <li>Ein JSON-Array in JSONL umwandeln, mit einem kompakten Objekt pro Zeile.</li>
    <li>JSONL zurück in ein formatiertes JSON-Array umwandeln.</li>
    <li>Die genaue Zeile mit ungültigem JSON in einer JSONL-Datei finden.</li>
    <li>Das Ergebnis als <code>.jsonl</code> oder <code>.json</code> herunterladen.</li>
</ul>

<h2>So funktioniert es</h2>
<ol>
    <li>Füge ein JSON-Array oder JSONL in das Eingabefeld ein.</li>
    <li>Wähle die Richtung oder klicke auf „Tauschen“.</li>
    <li>Kopiere das Ergebnis oder lade es herunter.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
