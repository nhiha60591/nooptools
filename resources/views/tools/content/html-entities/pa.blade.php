{{-- html-entities page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML ਵਿੱਚ ਕੋਡ ਅਤੇ ਚਿੰਨ੍ਹ ਸੁਰੱਖਿਅਤ ਢੰਗ ਨਾਲ ਦਿਖਾਓ</h2>
<p>ਇਸ ਟੂਲ ਨਾਲ ਤੁਸੀਂ ਬਲੌਗ ਪੋਸਟ ਵਿੱਚ ਕੋਡ ਦਾ ਨਮੂਨਾ ਪਾ ਸਕਦੇ ਹੋ, ਜਾਂ <code>&amp;amp;</code> ਅਤੇ <code>&amp;#39;</code> ਵਰਗੇ ਕੋਡਾਂ ਨਾਲ ਭਰੇ ਟੈਕਸਟ ਨੂੰ ਸਾਫ਼ ਕਰ ਸਕਦੇ ਹੋ।</p>

<h2>ਉਦਾਹਰਨ</h2>
<x-tool-example :tool="$tool" />

<h2>ਆਮ ਐਂਟੀਟੀਆਂ</h2>
<table>
    <thead>
        <tr><th>ਅੱਖਰ</th><th>ਐਂਟੀਟੀ</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>ਨਾ-ਟੁੱਟਣ ਵਾਲੀ ਸਪੇਸ</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>ਕੀ ਤੁਹਾਨੂੰ ਐਕਸੈਂਟ ਵਾਲੇ ਅੱਖਰ ਇਨਕੋਡ ਕਰਨ ਦੀ ਲੋੜ ਹੈ?</h2>
<p>ਆਮ ਪੰਨੇ ਉੱਤੇ ਨਹੀਂ। ਜੇ ਪੰਨਾ UTF-8 ਵਿੱਚ ਸੰਭਾਲਿਆ ਹੋਵੇ, ਤਾਂ é ਵਰਗੇ ਅੱਖਰ ਜਿਵੇਂ ਹਨ ਉਵੇਂ ਹੀ ਠੀਕ ਦਿਸਦੇ ਹਨ। ਇਨ੍ਹਾਂ ਨੂੰ ਸਿਰਫ਼ ਪੁਰਾਣੇ ਸਿਸਟਮਾਂ ਜਾਂ ਉਨ੍ਹਾਂ ਈਮੇਲਾਂ ਲਈ ਇਨਕੋਡ ਕਰੋ ਜੋ ਇਨ੍ਹਾਂ ਨੂੰ ਵਿਗਾੜ ਦਿੰਦੀਆਂ ਹਨ।</p>
