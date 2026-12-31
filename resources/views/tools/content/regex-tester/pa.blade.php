{{-- regex-tester page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ਵਰਤਣ ਤੋਂ ਪਹਿਲਾਂ ਪੈਟਰਨ ਨੂੰ ਪਰਖੋ</h2>
<p>ਇੱਕ ਰੈਗੂਲਰ ਐਕਸਪ੍ਰੈਸ਼ਨ ਅਤੇ ਇੱਕ ਟੈਕਸਟ ਲਿਖੋ ਅਤੇ ਤੁਰੰਤ ਦੇਖੋ ਕਿ ਇਹ ਕੀ ਮੈਚ ਕਰਦਾ ਹੈ। ਹਰ ਮੈਚ ਹਾਈਲਾਈਟ ਹੁੰਦਾ ਹੈ ਅਤੇ ਉਸਦੀ ਪੋਜ਼ੀਸ਼ਨ ਤੇ ਗਰੁੱਪਾਂ ਸਮੇਤ ਸੂਚੀ ਵਿੱਚ ਦਿਖਾਇਆ ਜਾਂਦਾ ਹੈ।</p>

<h2>ਇਸਨੂੰ ਕਿਵੇਂ ਵਰਤਣਾ ਹੈ</h2>
<ol>
    <li>ਪੈਟਰਨ ਸਲੈਸ਼ ਤੋਂ ਬਿਨਾਂ ਲਿਖੋ ਅਤੇ ਲੋੜੀਂਦੇ ਫਲੈਗ ਚਾਲੂ ਕਰੋ।</li>
    <li>ਖੋਜਣ ਲਈ ਟੈਕਸਟ ਪੇਸਟ ਕਰੋ।</li>
    <li>ਚਾਹੋ ਤਾਂ <strong>Replace with</strong> ਭਰੋ ਤਾਂ ਜੋ ਬਦਲਣ ਤੋਂ ਬਾਅਦ ਦਾ ਟੈਕਸਟ ਦੇਖ ਸਕੋ।</li>
</ol>

<h2>ਤੁਰੰਤ ਹਵਾਲਾ</h2>
<table>
    <thead>
        <tr><th>ਪੈਟਰਨ</th><th>ਮੈਚ ਕਰਦਾ ਹੈ</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>ਇੱਕ ਅੰਕ</td></tr>
        <tr><td><code>\w</code></td><td>a ਤੋਂ z ਤੱਕ ਦਾ ਇੱਕ ਅੱਖਰ, ਇੱਕ ਅੰਕ ਜਾਂ ਅੰਡਰਸਕੋਰ</td></tr>
        <tr><td><code>\s</code></td><td>ਇੱਕ ਸਪੇਸ, ਟੈਬ ਜਾਂ ਲਾਈਨ ਬ੍ਰੇਕ</td></tr>
        <tr><td><code>.</code></td><td>ਲਾਈਨ ਬ੍ਰੇਕ ਤੋਂ ਇਲਾਵਾ ਕੋਈ ਵੀ ਅੱਖਰ</td></tr>
        <tr><td><code>a*</code></td><td>ਸਿਫ਼ਰ ਜਾਂ ਵੱਧ ਵਾਰ</td></tr>
        <tr><td><code>a+</code></td><td>ਇੱਕ ਜਾਂ ਵੱਧ ਵਾਰ</td></tr>
        <tr><td><code>a?</code></td><td>ਸਿਫ਼ਰ ਜਾਂ ਇੱਕ ਵਾਰ</td></tr>
        <tr><td><code>[abc]</code></td><td>ਇਹਨਾਂ ਵਿੱਚੋਂ ਇੱਕ ਅੱਖਰ</td></tr>
        <tr><td><code>(abc)</code></td><td>ਇੱਕ ਗਰੁੱਪ ਜਿਸਨੂੰ ਤੁਸੀਂ <code>$1</code> ਵਜੋਂ ਦੁਬਾਰਾ ਵਰਤ ਸਕਦੇ ਹੋ</td></tr>
        <tr><td><code>^</code> ਅਤੇ <code>$</code></td><td>ਟੈਕਸਟ ਦੀ ਸ਼ੁਰੂਆਤ ਅਤੇ ਅੰਤ, ਜਾਂ m ਫਲੈਗ ਨਾਲ ਹਰ ਲਾਈਨ ਦੀ</td></tr>
    </tbody>
</table>
