{{-- html-to-jsx page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React ਲਈ HTML ਨੂੰ JSX ਵਿੱਚ ਬਦਲੋ</h2>
<p>ਟੈਮਪਲੇਟ, ਡਿਜ਼ਾਈਨ ਟੂਲ ਜਾਂ ਪੁਰਾਣੇ ਪੇਜ ਤੋਂ ਮਾਰਕਅੱਪ ਕਾਪੀ ਕਰਕੇ React ਕੰਪੋਨੈਂਟ ਵਿੱਚ ਲਿਜਾਣ ਸਮੇਂ ਦਰਜਨਾਂ ਐਟਰੀਬਿਊਟ ਹੱਥੀਂ ਠੀਕ ਕਰਨੇ ਪੈਂਦੇ ਹਨ। ਇੱਥੇ HTML ਪੇਸਟ ਕਰੋ ਅਤੇ ਤੁਹਾਨੂੰ ਅਜਿਹਾ JSX ਮਿਲੇਗਾ ਜੋ ਸਿੱਧਾ ਕੰਪੋਨੈਂਟ ਵਿੱਚ ਵਰਤਿਆ ਜਾ ਸਕੇ।</p>

<h2>ਇਸ ਨਾਲ ਤੁਸੀਂ ਕੀ ਕਰ ਸਕਦੇ ਹੋ?</h2>
<ul>
    <li>ਐਟਰੀਬਿਊਟ ਦੇ ਨਾਮ ਬਦਲੋ: <code>class</code> ਤੋਂ <code>className</code>, <code>for</code> ਤੋਂ <code>htmlFor</code>, <code>tabindex</code> ਤੋਂ <code>tabIndex</code> ਅਤੇ ਹੋਰ।</li>
    <li>ਇਨਲਾਈਨ ਸਟਾਈਲਾਂ ਨੂੰ ਸਟਾਈਲ ਆਬਜੈਕਟ ਵਿੱਚ ਬਦਲੋ।</li>
    <li><code>&lt;img /&gt;</code> ਅਤੇ <code>&lt;input /&gt;</code> ਵਰਗੇ ਵੌਇਡ ਟੈਗਾਂ ਨੂੰ ਸੈਲਫ-ਕਲੋਜ਼ ਕਰੋ।</li>
    <li>ਕਈ ਰੂਟ ਐਲੀਮੈਂਟਾਂ ਨੂੰ ਫਰੈਗਮੈਂਟ ਵਿੱਚ, ਜਾਂ ਪੂਰੇ ਕੰਪੋਨੈਂਟ ਵਿੱਚ ਲਪੇਟੋ।</li>
</ul>

<h2>ਵਰਤੋਂ ਦਾ ਤਰੀਕਾ</h2>
<ol>
    <li>ਇਨਪੁੱਟ ਪੈਨ ਵਿੱਚ HTML ਪੇਸਟ ਕਰੋ।</li>
    <li>ਜੇ ਤੁਹਾਨੂੰ ਤਿਆਰ ਕੰਪੋਨੈਂਟ ਚਾਹੀਦਾ ਹੈ ਤਾਂ "Wrap in component" ਚਾਲੂ ਕਰੋ।</li>
    <li>JSX ਨੂੰ ਆਪਣੇ ਪ੍ਰੋਜੈਕਟ ਵਿੱਚ ਕਾਪੀ ਕਰੋ।</li>
</ol>

<h2>ਉਦਾਹਰਣ</h2>
<x-tool-example :tool="$tool" />
