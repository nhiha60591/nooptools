{{-- json-to-jsonl page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti tra JSON e JSON Lines</h2>
<p>Molti strumenti, da BigQuery ed Elasticsearch fino al fine-tuning di OpenAI, richiedono un record JSON per riga. Trasforma un array JSON in JSONL oppure riconverti JSONL in un array JSON leggibile.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Converti un array JSON in JSONL, con un oggetto compatto per riga.</li>
    <li>Riconverti JSONL in un array JSON formattato.</li>
    <li>Trova la riga esatta con JSON non valido in un file JSONL.</li>
    <li>Scarica il risultato come <code>.jsonl</code> o <code>.json</code>.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Incolla un array JSON o un JSONL nel riquadro Input.</li>
    <li>Scegli la direzione della conversione, oppure premi Inverti.</li>
    <li>Copia o scarica il risultato.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
