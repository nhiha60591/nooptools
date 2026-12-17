{{-- json-to-jsonl page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Conversie între JSON și JSON Lines</h2>
<p>Multe instrumente, de la BigQuery și Elasticsearch până la ajustarea fină a modelelor OpenAI, cer câte o înregistrare JSON pe fiecare rând. Transformă un array JSON în JSONL sau transformă JSONL înapoi într-un array JSON ușor de citit.</p>

<h2>Ce poți face cu el?</h2>
<ul>
    <li>Convertește un array JSON în JSONL, câte un obiect compact pe fiecare rând.</li>
    <li>Convertește JSONL înapoi într-un array JSON formatat frumos.</li>
    <li>Găsește rândul exact cu JSON invalid dintr-un fișier JSONL.</li>
    <li>Descarcă rezultatul ca <code>.jsonl</code> sau <code>.json</code>.</li>
</ul>

<h2>Cum se folosește</h2>
<ol>
    <li>Lipește un array JSON sau JSONL în panoul de intrare.</li>
    <li>Alege direcția sau apasă Inversează.</li>
    <li>Copiază sau descarcă rezultatul.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
