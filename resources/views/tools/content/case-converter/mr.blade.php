{{-- case-converter page content (mr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>मजकूराचे नामकरण केसेस मध्ये रूपांतर करा</h2>
<p>व्हेरिएबल, कॉलम आणि की काही सेकंदात पुन्हा नाव द्या. प्रत्येक ओळीत एक नाव पेस्ट करा आणि ती सर्व camelCase, snake_case, kebab-case किंवा इतर केसमध्ये रूपांतरित करा. <code>getUserByID</code> किंवा <code>HTTP response</code> सारख्या मिश्र इनपुटमध्येही कन्व्हर्टर शब्द योग्यरीत्या वेगळे करतो.</p>

<h2>या केस कन्व्हर्टरने तुम्ही काय करू शकता?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase किंवा UPPERCASE मध्ये रूपांतर करा.</li>
    <li>संपूर्ण यादी एकाच वेळी रूपांतरित करा: प्रत्येक ओळ स्वतंत्रपणे रूपांतरित होते.</li>
    <li>अक्षरांवर स्वल्पविराम व अ‍ॅक्सेंट असलेल्या अक्षरांसह कोणतीही भाषा वापरा.</li>
</ul>

<h2>केसचे रूपांतर कसे करावे</h2>
<ol>
    <li>तुमचा मजकूर Input पॅनमध्ये पेस्ट करा, प्रत्येक ओळीत एक नाव.</li>
    <li>केस निवडा.</li>
    <li>परिणाम कॉपी करा.</li>
</ol>

<h2>नामकरण केसेस एका नजरेत</h2>
<table>
    <thead><tr><th>केस</th><th>उदाहरण</th><th>सामान्यतः वापरले जाते</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript आणि Java व्हेरिएबल</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>क्लास आणि कंपोनंट नावे</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby आणि डेटाबेस कॉलम</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS क्लास आणि फाइल नावे</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>स्थिरांक आणि एन्व्हायर्नमेंट व्हेरिएबल</td></tr>
    </tbody>
</table>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
