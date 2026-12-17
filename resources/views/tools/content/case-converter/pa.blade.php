{{-- case-converter page content (pa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ਨਾਮਕਰਨ ਦੇ ਕੇਸਾਂ ਵਿਚਕਾਰ ਟੈਕਸਟ ਬਦਲੋ</h2>
<p>ਵੇਰੀਏਬਲ, ਕਾਲਮ ਅਤੇ ਕੀਆਂ ਦੇ ਨਾਮ ਸਕਿੰਟਾਂ ਵਿੱਚ ਬਦਲੋ। ਹਰ ਲਾਈਨ ਵਿੱਚ ਇੱਕ ਨਾਮ ਪੇਸਟ ਕਰੋ ਅਤੇ ਉਹਨਾਂ ਸਾਰਿਆਂ ਨੂੰ camelCase, snake_case, kebab-case ਜਾਂ ਕਿਸੇ ਹੋਰ ਕੇਸ ਵਿੱਚ ਬਦਲੋ। ਬਦਲਣ ਵਾਲਾ ਮਿਲਵੇਂ ਇਨਪੁੱਟ ਵਿੱਚ ਵੀ ਸ਼ਬਦਾਂ ਨੂੰ ਸਹੀ ਤਰ੍ਹਾਂ ਵੱਖ ਕਰਦਾ ਹੈ, ਜਿਵੇਂ <code>getUserByID</code> ਜਾਂ <code>HTTP response</code>।</p>

<h2>ਇਸ ਕੇਸ ਬਦਲਣ ਵਾਲੇ ਨਾਲ ਤੁਸੀਂ ਕੀ ਕਰ ਸਕਦੇ ਹੋ?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase ਜਾਂ UPPERCASE ਵਿੱਚ ਬਦਲੋ।</li>
    <li>ਪੂਰੀ ਸੂਚੀ ਇੱਕੋ ਵਾਰ ਬਦਲੋ: ਹਰ ਲਾਈਨ ਨੂੰ ਵੱਖਰੇ ਤੌਰ 'ਤੇ ਬਦਲਿਆ ਜਾਂਦਾ ਹੈ।</li>
    <li>ਕੋਈ ਵੀ ਭਾਸ਼ਾ ਵਰਤੋ, ਜਿਸ ਵਿੱਚ ਲਗਾਂ ਮਾਤਰਾਂ ਵਾਲੇ ਅੱਖਰ ਵੀ ਸ਼ਾਮਲ ਹਨ।</li>
</ul>

<h2>ਕੇਸ ਕਿਵੇਂ ਬਦਲਣਾ ਹੈ</h2>
<ol>
    <li>ਆਪਣਾ ਟੈਕਸਟ Input ਪੈਨ ਵਿੱਚ ਪੇਸਟ ਕਰੋ, ਹਰ ਲਾਈਨ ਵਿੱਚ ਇੱਕ ਨਾਮ।</li>
    <li>ਕੇਸ ਚੁਣੋ।</li>
    <li>ਨਤੀਜਾ ਕਾਪੀ ਕਰੋ।</li>
</ol>

<h2>ਨਾਮਕਰਨ ਦੇ ਕੇਸ ਇੱਕ ਨਜ਼ਰ ਵਿੱਚ</h2>
<table>
    <thead><tr><th>ਕੇਸ</th><th>ਉਦਾਹਰਣ</th><th>ਇਹਨਾਂ ਵਿੱਚ ਆਮ</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript ਅਤੇ Java ਵੇਰੀਏਬਲ</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ਕਲਾਸ ਅਤੇ ਕੰਪੋਨੈਂਟ ਦੇ ਨਾਮ</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby ਅਤੇ ਡੇਟਾਬੇਸ ਕਾਲਮ</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS ਕਲਾਸਾਂ ਅਤੇ ਫਾਈਲ ਨਾਮ</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>ਸਥਿਰਾਂਕ ਅਤੇ ਵਾਤਾਵਰਣ ਵੇਰੀਏਬਲ</td></tr>
    </tbody>
</table>

<h2>ਉਦਾਹਰਣ</h2>
<x-tool-example :tool="$tool" />
