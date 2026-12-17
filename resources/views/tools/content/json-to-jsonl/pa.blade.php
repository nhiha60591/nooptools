{{-- json-to-jsonl page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON ਅਤੇ JSON Lines ਵਿਚਕਾਰ ਬਦਲੋ</h2>
<p>BigQuery ਅਤੇ Elasticsearch ਤੋਂ ਲੈ ਕੇ OpenAI fine-tuning ਤੱਕ, ਬਹੁਤ ਸਾਰੇ ਟੂਲ ਹਰ ਲਾਈਨ ਵਿੱਚ ਇੱਕ JSON ਰਿਕਾਰਡ ਚਾਹੁੰਦੇ ਹਨ। JSON ਐਰੇ ਨੂੰ JSONL ਵਿੱਚ ਬਦਲੋ, ਜਾਂ JSONL ਨੂੰ ਵਾਪਸ ਪੜ੍ਹਨਯੋਗ ਐਰੇ ਵਿੱਚ ਬਦਲੋ।</p>

<h2>ਤੁਸੀਂ ਇਸ ਨਾਲ ਕੀ ਕਰ ਸਕਦੇ ਹੋ?</h2>
<ul>
    <li>JSON ਐਰੇ ਨੂੰ JSONL ਵਿੱਚ ਬਦਲੋ, ਹਰ ਲਾਈਨ ਵਿੱਚ ਇੱਕ ਸੰਖੇਪ ਔਬਜੈਕਟ।</li>
    <li>JSONL ਨੂੰ ਵਾਪਸ ਸੁੰਦਰ ਫਾਰਮੈਟ ਵਾਲੀ JSON ਐਰੇ ਵਿੱਚ ਬਦਲੋ।</li>
    <li>JSONL ਫਾਈਲ ਵਿੱਚ ਗਲਤ JSON ਵਾਲੀ ਸਹੀ ਲਾਈਨ ਲੱਭੋ।</li>
    <li>ਨਤੀਜਾ <code>.jsonl</code> ਜਾਂ <code>.json</code> ਵਜੋਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ul>

<h2>ਇਸਦੀ ਵਰਤੋਂ ਕਿਵੇਂ ਕਰੀਏ</h2>
<ol>
    <li>Input ਪੈਨ ਵਿੱਚ JSON ਐਰੇ ਜਾਂ JSONL ਪੇਸਟ ਕਰੋ।</li>
    <li>ਦਿਸ਼ਾ ਚੁਣੋ, ਜਾਂ Swap ਦਬਾਓ।</li>
    <li>ਨਤੀਜਾ ਕਾਪੀ ਜਾਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ol>

<h2>ਉਦਾਹਰਣ</h2>
<x-tool-example :tool="$tool" />
