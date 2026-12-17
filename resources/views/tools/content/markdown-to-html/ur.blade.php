{{-- markdown-to-html page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown کو HTML میں تبدیل کریں</h2>
<p>Markdown میں لکھیں اور صاف ستھرا HTML حاصل کریں جسے آپ کسی CMS، ای میل ٹیمپلیٹ یا ویب پیج میں پیسٹ کر سکیں۔ لائیو پری ویو ٹائپ کرتے ہی دکھاتا ہے کہ نتیجہ کیسا نظر آئے گا۔</p>

<h2>اس کنورٹر سے آپ کیا کر سکتے ہیں؟</h2>
<ul>
    <li>GitHub-flavored Markdown کو تبدیل کریں: ہیڈنگز، فہرستیں، لنکس، تصاویر، ٹیبلز، ٹاسک لسٹس اور فینسڈ کوڈ بلاکس۔</li>
    <li>ایڈیٹر کے نیچے رینڈر شدہ HTML کا لائیو پری ویو دیکھیں۔</li>
    <li><code>.md</code> فائل کھولیں اور نتیجہ <code>.html</code> فائل کے طور پر ڈاؤن لوڈ کریں۔</li>
</ul>

<h2>Markdown کو HTML میں کیسے تبدیل کریں</h2>
<ol>
    <li>Input پین میں Markdown ٹائپ یا پیسٹ کریں، یا Open file پر کلک کریں۔</li>
    <li>Preview میں نتیجہ چیک کریں۔</li>
    <li>HTML کاپی کریں یا اسے ڈاؤن لوڈ کریں۔</li>
</ol>

<h2>Markdown چیٹ شیٹ</h2>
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
<p>الٹی سمت میں تبدیلی چاہیے؟ <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML سے Markdown کنورٹر</a> استعمال کریں۔</p>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
