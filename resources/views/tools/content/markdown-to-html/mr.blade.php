{{-- markdown-to-html page content (mr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown ते HTML मध्ये रूपांतर कसे करावे</h2>
<p>Markdown मध्ये लिहा आणि CMS, ईमेल टेम्प्लेट किंवा वेब पेजमध्ये पेस्ट करण्यासाठी स्वच्छ HTML मिळवा. तुम्ही टाइप करताना लाइव्ह प्रिव्ह्यू दाखवतो की निकाल कसा दिसेल.</p>

<h2>या कन्व्हर्टरने तुम्ही काय करू शकता?</h2>
<ul>
    <li>GitHub-flavored Markdown चे रूपांतर करा: हेडिंग्ज, याद्या, लिंक्स, इमेजेस, टेबल्स, टास्क लिस्ट्स आणि फेन्स्ड कोड ब्लॉक्स.</li>
    <li>एडिटरच्या खाली रेंडर झालेल्या HTML चा लाइव्ह प्रिव्ह्यू पाहा.</li>
    <li>एक <code>.md</code> फाइल उघडा आणि निकाल <code>.html</code> फाइल म्हणून डाउनलोड करा.</li>
</ul>

<h2>Markdown ते HTML रूपांतर कसे करावे</h2>
<ol>
    <li>Input पेनमध्ये Markdown टाइप करा किंवा पेस्ट करा, किंवा फाइल उघडा वर क्लिक करा.</li>
    <li>प्रिव्ह्यूमध्ये निकाल तपासा.</li>
    <li>HTML कॉपी करा किंवा डाउनलोड करा.</li>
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
<p>उलट दिशेने रूपांतर हवे आहे? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML ते Markdown कन्व्हर्टर</a> वापरा.</p>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
