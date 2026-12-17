{{-- markdown-to-html page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown को HTML में बदलें</h2>
<p>Markdown में लिखें और साफ़-सुथरा HTML पाएँ, जिसे आप किसी CMS, ईमेल टेम्पलेट या वेब पेज में पेस्ट कर सकें। टाइप करते समय लाइव प्रीव्यू दिखाता है कि नतीजा कैसा दिखेगा।</p>

<h2>इस कन्वर्टर से आप क्या कर सकते हैं?</h2>
<ul>
    <li>GitHub-flavored Markdown बदलें: हेडिंग, लिस्ट, लिंक, इमेज, टेबल, टास्क लिस्ट और फ़ेंस्ड कोड ब्लॉक।</li>
    <li>एडिटर के नीचे रेंडर किए गए HTML का लाइव प्रीव्यू देखें।</li>
    <li><code>.md</code> फ़ाइल खोलें और नतीजे को <code>.html</code> फ़ाइल के रूप में डाउनलोड करें।</li>
</ul>

<h2>Markdown को HTML में कैसे बदलें</h2>
<ol>
    <li>इनपुट पैन में Markdown टाइप या पेस्ट करें, या फ़ाइल खोलें पर क्लिक करें।</li>
    <li>प्रीव्यू में नतीजा जाँचें।</li>
    <li>HTML कॉपी करें या उसे डाउनलोड करें।</li>
</ol>

<h2>Markdown चीट शीट</h2>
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
<p>उल्टी दिशा में बदलना है? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML से Markdown कन्वर्टर</a> इस्तेमाल करें।</p>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
