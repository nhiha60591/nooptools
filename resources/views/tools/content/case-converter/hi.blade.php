{{-- case-converter page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>टेक्स्ट को अलग-अलग नेमिंग केस में बदलें</h2>
<p>वेरिएबल, कॉलम और की के नाम सेकंडों में बदलें। हर लाइन में एक नाम पेस्ट करें और सभी को एक साथ camelCase, snake_case, kebab-case या किसी दूसरे केस में बदलें। कन्वर्टर <code>getUserByID</code> या <code>HTTP response</code> जैसे मिले-जुले इनपुट में भी शब्दों को सही ढंग से अलग करता है।</p>

<h2>इस केस कन्वर्टर से आप क्या कर सकते हैं?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase या UPPERCASE में बदलें।</li>
    <li>पूरी सूची एक साथ बदलें: हर लाइन अलग से बदली जाती है।</li>
    <li>किसी भी भाषा का इस्तेमाल करें, जिसमें एक्सेंट वाले अक्षर भी शामिल हैं।</li>
</ul>

<h2>केस कैसे बदलें</h2>
<ol>
    <li>अपना टेक्स्ट इनपुट पैन में पेस्ट करें, हर लाइन में एक नाम।</li>
    <li>केस चुनें।</li>
    <li>नतीजा कॉपी करें।</li>
</ol>

<h2>नेमिंग केस एक नज़र में</h2>
<table>
    <thead><tr><th>केस</th><th>उदाहरण</th><th>आम तौर पर कहाँ</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript और Java वेरिएबल</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>क्लास और कंपोनेंट के नाम</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby और डेटाबेस कॉलम</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS क्लास और फ़ाइल नाम</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>कॉन्स्टेंट और एनवायरनमेंट वेरिएबल</td></tr>
    </tbody>
</table>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
