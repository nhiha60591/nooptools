{{-- case-converter page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>पाठलाई नामकरण केसमा बदल्नुहोस्</h2>
<p>भेरिएबल, कलम र कुञ्जीका नाम सेकेन्डमै बदल्नुहोस्। प्रत्येक लाइनमा एउटा नाम राखेर सबैलाई camelCase, snake_case, kebab-case वा अन्य केसमा बदल्नुहोस्। <code>getUserByID</code> वा <code>HTTP response</code> जस्तो मिश्रित इनपुटमा पनि यो कन्भर्टरले शब्दहरूलाई सही तरिकाले छुट्याउँछ।</p>

<h2>यो केस कन्भर्टरले के गर्न सक्छ?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase वा UPPERCASE मा बदल्नुहोस्।</li>
    <li>पूरै सूची एकैपटक बदल्नुहोस्: प्रत्येक लाइन छुट्टाछुट्टै बदलिन्छ।</li>
    <li>एक्सेन्ट चिन्ह भएका अक्षरसहित जुनसुकै भाषा प्रयोग गर्नुहोस्।</li>
</ul>

<h2>केस कसरी बदल्ने</h2>
<ol>
    <li>आफ्नो पाठ इनपुट प्यानमा टाँस्नुहोस्, प्रत्येक लाइनमा एउटा नाम राखेर।</li>
    <li>केस छान्नुहोस्।</li>
    <li>नतिजा कपी गर्नुहोस्।</li>
</ol>

<h2>नामकरण केसहरूको संक्षिप्त परिचय</h2>
<table>
    <thead><tr><th>केस</th><th>उदाहरण</th><th>सामान्यतः प्रयोग हुने ठाउँ</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript र Java का भेरिएबल</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>क्लास र कम्पोनेन्टका नाम</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby र डेटाबेस कलम</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS क्लास र फाइलका नाम</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>स्थिरांक र वातावरण भेरिएबल</td></tr>
    </tbody>
</table>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
