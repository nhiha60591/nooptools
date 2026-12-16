{{-- json-to-jsonl page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert between JSON and JSON Lines</h2>
<p>Many tools, from BigQuery and Elasticsearch to OpenAI fine-tuning, want one JSON record per line. Turn a JSON array into JSONL, or turn JSONL back into a readable array.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Convert a JSON array to JSONL, one compact object per line.</li>
    <li>Convert JSONL back to a pretty-printed JSON array.</li>
    <li>Find the exact line with invalid JSON in a JSONL file.</li>
    <li>Download the result as <code>.jsonl</code> or <code>.json</code>.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste a JSON array or JSONL into the Input pane.</li>
    <li>Choose the direction, or press Swap.</li>
    <li>Copy or download the result.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
