{{-- json-to-jsonl page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Átalakítás JSON és JSON Lines között</h2>
<p>Sok eszköz, a BigQuery és az Elasticsearch-től az OpenAI finomhangolásig, soronként egy JSON rekordot vár. Alakítsa a JSON tömböt JSONL formátumra, vagy a JSONL-t olvasható JSON tömbbé.</p>

<h2>Mire használhatja?</h2>
<ul>
    <li>JSON tömb átalakítása JSONL formátumra, soronként egy tömör objektummal.</li>
    <li>JSONL visszaalakítása tagolt, olvasható JSON tömbbé.</li>
    <li>Megtalálni a JSONL fájlban az érvénytelen JSON-t tartalmazó pontos sort.</li>
    <li>Az eredmény letöltése <code>.jsonl</code> vagy <code>.json</code> formátumban.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illessze be a JSON tömböt vagy a JSONL-t a Bemenet panelbe.</li>
    <li>Válassza ki az átalakítás irányát, vagy nyomja meg a Csere gombot.</li>
    <li>Másolja vagy töltse le az eredményt.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
