{{-- json-to-toml page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON ਨੂੰ TOML ਵਿੱਚ ਬਦਲੋ</h2>
<p>ਕੀ ਤੁਹਾਨੂੰ TOML ਵਿੱਚ ਕੌਨਫ਼ਿਗ ਫਾਈਲ ਚਾਹੀਦੀ ਹੈ ਪਰ ਤੁਹਾਡਾ ਡੇਟਾ JSON ਵਿੱਚ ਹੈ? ਇਸਨੂੰ ਇੱਥੇ ਪੇਸਟ ਕਰੋ। ਨੈਸਟਡ ਔਬਜੈਕਟ TOML ਟੇਬਲ ਬਣ ਜਾਂਦੇ ਹਨ ਅਤੇ ਔਬਜੈਕਟਾਂ ਦੀਆਂ ਸੂਚੀਆਂ ਟੇਬਲਾਂ ਦੇ ਐਰੇ ਬਣ ਜਾਂਦੀਆਂ ਹਨ।</p>

<h2>ਇਸ ਨਾਲ ਤੁਸੀਂ ਕੀ ਕਰ ਸਕਦੇ ਹੋ?</h2>
<ul>
    <li>ਨੈਸਟਡ ਔਬਜੈਕਟਾਂ ਨੂੰ <code>[tables]</code> ਵਿੱਚ ਬਦਲੋ।</li>
    <li>ਔਬਜੈਕਟਾਂ ਦੀਆਂ ਸੂਚੀਆਂ ਨੂੰ <code>[[arrays of tables]]</code> ਵਿੱਚ ਬਦਲੋ।</li>
    <li>null ਮੁੱਲਾਂ ਨੂੰ ਛੱਡ ਦਿਓ, ਕਿਉਂਕਿ TOML ਉਨ੍ਹਾਂ ਨੂੰ ਸਪੋਰਟ ਨਹੀਂ ਕਰਦਾ।</li>
    <li>ਨਤੀਜਾ ਇੱਕ <code>.toml</code> ਫਾਈਲ ਵਜੋਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ul>

<h2>ਇਸਨੂੰ ਕਿਵੇਂ ਵਰਤਣਾ ਹੈ</h2>
<ol>
    <li>Input ਪੈਨ ਵਿੱਚ ਇੱਕ JSON ਔਬਜੈਕਟ ਪੇਸਟ ਕਰੋ।</li>
    <li>TOML ਆਉਟਪੁੱਟ ਦੀ ਜਾਂਚ ਕਰੋ।</li>
    <li>ਇਸਨੂੰ ਕਾਪੀ ਕਰੋ ਜਾਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ol>

<h2>ਉਦਾਹਰਨ</h2>
<x-tool-example :tool="$tool" />
