{{-- markdown-to-html page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown থেকে HTML-এ রূপান্তর করুন</h2>
<p>Markdown-এ লিখুন আর পরিষ্কার HTML পান, যা CMS, ইমেইল টেমপ্লেট বা ওয়েব পেজে পেস্ট করতে পারবেন। টাইপ করার সাথে সাথেই লাইভ প্রিভিউতে দেখা যাবে ফলাফল কেমন দেখাবে।</p>

<h2>এই কনভার্টার দিয়ে কী কী করা যায়?</h2>
<ul>
    <li>GitHub-flavored Markdown রূপান্তর করুন: হেডিং, লিস্ট, লিংক, ছবি, টেবিল, টাস্ক লিস্ট এবং ফেন্সড কোড ব্লক।</li>
    <li>এডিটরের নিচে রেন্ডার করা HTML-এর লাইভ প্রিভিউ দেখুন।</li>
    <li>একটি <code>.md</code> ফাইল খুলুন এবং ফলাফল <code>.html</code> ফাইল হিসেবে ডাউনলোড করুন।</li>
</ul>

<h2>কীভাবে Markdown থেকে HTML-এ রূপান্তর করবেন</h2>
<ol>
    <li>Input প্যানে Markdown টাইপ বা পেস্ট করুন, অথবা Open file-এ ক্লিক করুন।</li>
    <li>Preview-তে ফলাফল দেখে নিন।</li>
    <li>HTML কপি করুন বা ডাউনলোড করুন।</li>
</ol>

<h2>Markdown চিট শিট</h2>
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
<p>উল্টোটা দরকার? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML থেকে Markdown কনভার্টার</a> ব্যবহার করুন।</p>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
