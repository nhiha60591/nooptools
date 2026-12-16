{{-- json-to-jsonl page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte entre JSON y JSON Lines</h2>
<p>Muchas herramientas, de BigQuery y Elasticsearch al ajuste fino de OpenAI, quieren un registro JSON por línea. Convierte un array JSON en JSONL o JSONL de nuevo en un array legible.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Convertir un array JSON a JSONL, un objeto compacto por línea.</li>
    <li>Convertir JSONL a un array JSON bien formateado.</li>
    <li>Encontrar la línea exacta con JSON no válido en un archivo JSONL.</li>
    <li>Descargar el resultado como <code>.jsonl</code> o <code>.json</code>.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega un array JSON o JSONL en el panel de entrada.</li>
    <li>Elige la dirección o pulsa Intercambiar.</li>
    <li>Copia o descarga el resultado.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
