{{-- json-to-jsonl page content (ml). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, JSON Lines എന്നിവയ്ക്കിടയിൽ മാറ്റുക</h2>
<p>BigQuery, Elasticsearch മുതൽ OpenAI fine-tuning വരെ പല ടൂളുകളും ഓരോ വരിയിലും ഒരു JSON റെക്കോർഡ് വീതം ആവശ്യപ്പെടുന്നു. ഒരു JSON അറേ JSONL ആക്കി മാറ്റുക, അല്ലെങ്കിൽ JSONL വായിക്കാൻ എളുപ്പമുള്ള JSON അറേ ആക്കി മാറ്റുക.</p>

<h2>ഇതുകൊണ്ട് എന്തൊക്കെ ചെയ്യാം?</h2>
<ul>
    <li>ഒരു JSON അറേ JSONL ആക്കി മാറ്റുക, ഓരോ വരിയിലും ഒരു ചുരുക്ക ഒബ്ജക്റ്റ് വീതം.</li>
    <li>JSONL തിരികെ ഭംഗിയായി ഫോർമാറ്റ് ചെയ്ത JSON അറേ ആക്കി മാറ്റുക.</li>
    <li>JSONL ഫയലിൽ അസാധുവായ JSON ഉള്ള കൃത്യമായ വരി കണ്ടെത്തുക.</li>
    <li>ഫലം <code>.jsonl</code> അല്ലെങ്കിൽ <code>.json</code> ആയി ഡൗൺലോഡ് ചെയ്യുക.</li>
</ul>

<h2>ഉപയോഗിക്കുന്ന വിധം</h2>
<ol>
    <li>ഇൻപുട്ട് പാനിൽ ഒരു JSON അറേ അല്ലെങ്കിൽ JSONL ഒട്ടിക്കുക.</li>
    <li>ദിശ തിരഞ്ഞെടുക്കുക, അല്ലെങ്കിൽ Swap അമർത്തുക.</li>
    <li>ഫലം പകർത്തുക അല്ലെങ്കിൽ ഡൗൺലോഡ് ചെയ്യുക.</li>
</ol>

<h2>ഉദാഹരണം</h2>
<x-tool-example :tool="$tool" />
