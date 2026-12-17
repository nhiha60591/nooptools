{{-- json-to-jsonl page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod mezi JSON a JSON Lines</h2>
<p>Mnoho nástrojů, od BigQuery a Elasticsearch až po doladění modelů OpenAI, očekává jeden záznam JSON na řádek. Převeďte pole JSON na JSONL, nebo převeďte JSONL zpět na čitelné pole JSON.</p>

<h2>Co s ním můžete dělat?</h2>
<ul>
    <li>Převést pole JSON na JSONL, jeden kompaktní objekt na řádek.</li>
    <li>Převést JSONL zpět na pole JSON s odsazením.</li>
    <li>Najít přesný řádek s neplatným JSON v souboru JSONL.</li>
    <li>Stáhnout výsledek jako <code>.jsonl</code> nebo <code>.json</code>.</li>
</ul>

<h2>Jak nástroj použít</h2>
<ol>
    <li>Vložte pole JSON nebo JSONL do vstupního panelu.</li>
    <li>Zvolte směr převodu, nebo stiskněte Prohodit.</li>
    <li>Zkopírujte nebo stáhněte výsledek.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
