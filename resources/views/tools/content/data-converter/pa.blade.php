{{-- data-converter page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML ਅਤੇ CSV ਵਿਚਕਾਰ ਬਦਲੋ</h2>
<p>ਸਕ੍ਰਿਪਟ ਲਿਖੇ ਬਿਨਾਂ ਫਾਰਮੈਟਾਂ ਵਿਚਕਾਰ ਡਾਟਾ ਲਿਜਾਓ। ਕਿਸੇ ਕੌਂਫਿਗ ਫਾਈਲ ਲਈ JSON API ਜਵਾਬ ਨੂੰ YAML ਵਿੱਚ, ਆਪਣੀ ਐਪ ਲਈ CSV ਐਕਸਪੋਰਟ ਨੂੰ JSON ਵਿੱਚ, ਜਾਂ ਕਿਸੇ XML ਫੀਡ ਨੂੰ ਵਰਤਣਯੋਗ JSON ਵਿੱਚ ਬਦਲੋ।</p>

<h2>ਇਹ ਕਨਵਰਟਰ ਕੀ ਕਰ ਸਕਦਾ ਹੈ?</h2>
<ul>
    <li>JSON, YAML, XML ਅਤੇ CSV ਵਿਚਕਾਰ ਕਿਸੇ ਵੀ ਦਿਸ਼ਾ ਵਿੱਚ ਬਦਲੋ।</li>
    <li>ਆਉਟਪੁੱਟ ਨੂੰ ਵਾਪਸ ਇਨਪੁੱਟ ਬਣਾਉਣ ਅਤੇ ਦਿਸ਼ਾ ਉਲਟਾਉਣ ਲਈ Swap 'ਤੇ ਕਲਿੱਕ ਕਰੋ।</li>
    <li>CSV ਅਤੇ XML ਤੋਂ ਸੰਖਿਆਵਾਂ ਅਤੇ true/false ਮੁੱਲ JSON ਅਤੇ YAML ਵਿੱਚ ਅਸਲੀ ਸੰਖਿਆਵਾਂ ਅਤੇ ਬੂਲੀਅਨ ਵਜੋਂ ਲਓ।</li>
    <li>ਜਦੋਂ CSV ਫਾਈਲ ਖ਼ਰਾਬ ਹੋਵੇ, ਤਾਂ ਕਤਾਰ ਨੰਬਰ ਸਮੇਤ ਸਾਫ਼ ਗਲਤੀ ਵੇਖੋ।</li>
    <li>ਸਹੀ ਐਕਸਟੈਨਸ਼ਨ ਨਾਲ ਨਤੀਜਾ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ul>

<h2>ਡਾਟਾ ਕਿਵੇਂ ਬਦਲੀਏ</h2>
<ol>
    <li>ਆਪਣਾ ਡਾਟਾ Input ਪੈਨ ਵਿੱਚ ਪੇਸਟ ਕਰੋ, ਜਾਂ Open file 'ਤੇ ਕਲਿੱਕ ਕਰੋ।</li>
    <li>From ਅਤੇ To ਫਾਰਮੈਟ ਚੁਣੋ।</li>
    <li>ਨਤੀਜਾ ਕਾਪੀ ਕਰੋ ਜਾਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ol>

<h2>ਮੈਨੂੰ ਕਿਹੜਾ ਫਾਰਮੈਟ ਵਰਤਣਾ ਚਾਹੀਦਾ ਹੈ?</h2>
<table>
    <thead><tr><th>ਫਾਰਮੈਟ</th><th>ਕਿਸ ਲਈ ਸਭ ਤੋਂ ਵਧੀਆ</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs ਅਤੇ ਵੈੱਬ ਐਪਾਂ</td></tr>
        <tr><td>YAML</td><td>ਲੋਕਾਂ ਵੱਲੋਂ ਸੋਧੀਆਂ ਜਾਣ ਵਾਲੀਆਂ ਕੌਂਫਿਗ ਫਾਈਲਾਂ, ਜਿਵੇਂ ਕਿ Docker Compose, Kubernetes ਅਤੇ CI pipelines</td></tr>
        <tr><td>XML</td><td>ਪੁਰਾਣੇ APIs, ਫੀਡਾਂ ਅਤੇ ਐਟ੍ਰੀਬਿਊਟ ਵਾਲੇ ਦਸਤਾਵੇਜ਼</td></tr>
        <tr><td>CSV</td><td>Excel ਅਤੇ Google Sheets ਵਰਗੀਆਂ ਸਪ੍ਰੈੱਡਸ਼ੀਟਾਂ ਲਈ ਟੇਬਲ</td></tr>
    </tbody>
</table>

<h2>ਉਦਾਹਰਨ</h2>
<x-tool-example :tool="$tool" />
