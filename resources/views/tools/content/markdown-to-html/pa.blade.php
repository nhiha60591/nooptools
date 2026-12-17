{{-- markdown-to-html page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown ਨੂੰ HTML ਵਿੱਚ ਬਦਲੋ</h2>
<p>Markdown ਵਿੱਚ ਲਿਖੋ ਅਤੇ ਸਾਫ਼ HTML ਪ੍ਰਾਪਤ ਕਰੋ, ਜਿਸਨੂੰ ਤੁਸੀਂ CMS, ਈਮੇਲ ਟੈਂਪਲੇਟ ਜਾਂ ਵੈੱਬ ਪੇਜ ਵਿੱਚ ਪੇਸਟ ਕਰ ਸਕਦੇ ਹੋ। ਲਾਈਵ ਪ੍ਰੀਵਿਊ ਦਿਖਾਉਂਦਾ ਹੈ ਕਿ ਤੁਸੀਂ ਟਾਈਪ ਕਰਦੇ ਸਮੇਂ ਨਤੀਜਾ ਕਿਵੇਂ ਦਿਖੇਗਾ।</p>

<h2>ਇਸ ਕਨਵਰਟਰ ਨਾਲ ਤੁਸੀਂ ਕੀ ਕਰ ਸਕਦੇ ਹੋ?</h2>
<ul>
    <li>GitHub-flavored Markdown ਨੂੰ ਬਦਲੋ: ਹੈਡਿੰਗ, ਸੂਚੀਆਂ, ਲਿੰਕ, ਤਸਵੀਰਾਂ, ਟੇਬਲ, ਟਾਸਕ ਸੂਚੀਆਂ ਅਤੇ ਫੈਂਸਡ ਕੋਡ ਬਲਾਕ।</li>
    <li>ਐਡੀਟਰ ਦੇ ਹੇਠਾਂ ਬਣੇ HTML ਦਾ ਲਾਈਵ ਪ੍ਰੀਵਿਊ ਵੇਖੋ।</li>
    <li>ਇੱਕ <code>.md</code> ਫਾਈਲ ਖੋਲ੍ਹੋ ਅਤੇ ਨਤੀਜੇ ਨੂੰ <code>.html</code> ਫਾਈਲ ਵਜੋਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ul>

<h2>Markdown ਨੂੰ HTML ਵਿੱਚ ਕਿਵੇਂ ਬਦਲਣਾ ਹੈ</h2>
<ol>
    <li>Input ਪੈਨ ਵਿੱਚ Markdown ਟਾਈਪ ਕਰੋ ਜਾਂ ਪੇਸਟ ਕਰੋ, ਜਾਂ ਫਾਈਲ ਖੋਲ੍ਹੋ 'ਤੇ ਕਲਿੱਕ ਕਰੋ।</li>
    <li>Preview ਵਿੱਚ ਨਤੀਜਾ ਜਾਂਚੋ।</li>
    <li>HTML ਕਾਪੀ ਕਰੋ ਜਾਂ ਡਾਊਨਲੋਡ ਕਰੋ।</li>
</ol>

<h2>Markdown ਚੀਟ ਸ਼ੀਟ</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>ਉਲਟੀ ਦਿਸ਼ਾ ਚਾਹੀਦੀ ਹੈ? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML ਤੋਂ Markdown ਕਨਵਰਟਰ</a> ਵਰਤੋ।</p>

<h2>ਉਦਾਹਰਨ</h2>
<x-tool-example :tool="$tool" />
