{{-- markdown-to-html page content (fa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تبدیل Markdown به HTML</h2>
<p>Markdown را بنویسید و HTML تمیزی بگیرید تا در CMS، قالب ایمیل یا صفحه وب خود قرار دهید. پیش‌نمایش زنده نشان می‌دهد نتیجه هنگام تایپ چگونه به نظر می‌رسد.</p>

<h2>این مبدل چه کارهایی می‌تواند انجام دهد؟</h2>
<ul>
    <li>تبدیل Markdown با طعم GitHub: عنوان‌ها، فهرست‌ها، پیوندها، تصاویر، جدول‌ها، فهرست وظایف و بلوک‌های کد محصور شده.</li>
    <li>مشاهده پیش‌نمایش زنده HTML رендر شده زیر ویرایشگر.</li>
    <li>باز کردن فایل <code>.md</code> و دانلود نتیجه به صورت فایل <code>.html</code>.</li>
</ul>

<h2>نحوه تبدیل Markdown به HTML</h2>
<ol>
    <li>Markdown را در بخش ورودی تایپ یا جای‌گذاری کنید، یا روی Open file کلیک کنید.</li>
    <li>نتیجه را در بخش پیش‌نمایش بررسی کنید.</li>
    <li>HTML را کپی کنید یا دانلود کنید.</li>
</ol>

<h2>راهنمای سریع Markdown</h2>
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
<p>به مسیر معکوس نیاز دارید؟ از <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">مبدل HTML به Markdown</a> استفاده کنید.</p>

<h2>نمونه</h2>
<x-tool-example :tool="$tool" />
