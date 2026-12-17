{{-- markdown-to-html page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown लाई HTML मा बदल्नुहोस्</h2>
<p>Markdown मा लेख्नुहोस् र CMS, इमेल टेम्प्लेट वा वेब पेजमा टाँस्न मिल्ने सफा HTML पाउनुहोस्। तपाईंले टाइप गर्दै जाँदा लाइभ प्रिव्यूले नतिजा कस्तो देखिन्छ भनेर देखाउँछ।</p>

<h2>यो कन्भर्टरले के गर्न सक्छ?</h2>
<ul>
    <li>GitHub-flavored Markdown कन्भर्ट गर्नुहोस्: हेडिङ, सूची, लिङ्क, तस्बिर, तालिका, टास्क सूची र fenced code block।</li>
    <li>सम्पादकको मुनि रेन्डर गरिएको HTML को लाइभ प्रिव्यू हेर्नुहोस्।</li>
    <li>एउटा <code>.md</code> फाइल खोल्नुहोस् र नतिजालाई <code>.html</code> फाइलको रूपमा डाउनलोड गर्नुहोस्।</li>
</ul>

<h2>Markdown लाई HTML मा कसरी बदल्ने</h2>
<ol>
    <li>इनपुट प्यानमा Markdown टाइप गर्नुहोस् वा टाँस्नुहोस्, वा फाइल खोल्नुहोस् मा क्लिक गर्नुहोस्।</li>
    <li>प्रिव्यूमा नतिजा जाँच गर्नुहोस्।</li>
    <li>HTML कपी गर्नुहोस् वा डाउनलोड गर्नुहोस्।</li>
</ol>

<h2>Markdown चिट सिट</h2>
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
<p>उल्टो दिशा चाहिन्छ? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML लाई Markdown मा बदल्ने कन्भर्टर</a> प्रयोग गर्नुहोस्।</p>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
