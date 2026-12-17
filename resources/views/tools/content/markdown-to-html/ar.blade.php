{{-- markdown-to-html page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تحويل Markdown إلى HTML</h2>
<p>اكتب بصيغة Markdown واحصل على HTML نظيف للصقه في نظام إدارة محتوى أو قالب بريد إلكتروني أو صفحة ويب. تعرض لك المعاينة المباشرة شكل النتيجة أثناء الكتابة.</p>

<h2>ماذا يمكنك أن تفعل بهذا المحوّل؟</h2>
<ul>
    <li>تحويل Markdown بنكهة GitHub: العناوين والقوائم والروابط والصور والجداول وقوائم المهام وكتل الشيفرة المسوّرة.</li>
    <li>مشاهدة معاينة مباشرة لـ HTML المعروض أسفل المحرّر.</li>
    <li>فتح ملف <code>.md</code> وتنزيل النتيجة كملف <code>.html</code>.</li>
</ul>

<h2>كيفية تحويل Markdown إلى HTML</h2>
<ol>
    <li>اكتب نص Markdown أو الصقه في لوحة الإدخال، أو انقر على «فتح ملف».</li>
    <li>تحقّق من النتيجة في المعاينة.</li>
    <li>انسخ HTML أو نزّله.</li>
</ol>

<h2>ورقة مرجعية سريعة لـ Markdown</h2>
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
<p>هل تحتاج إلى التحويل في الاتجاه المعاكس؟ استخدم <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">محوّل HTML إلى Markdown</a>.</p>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
