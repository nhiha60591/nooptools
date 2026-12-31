{{-- html-entities page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>اعرض الشيفرة والرموز في HTML بأمان</h2>
<p>استخدم هذه الأداة لوضع مقتطف من الشيفرة في تدوينة، أو لتنظيف نص مليء برموز مثل <code>&amp;amp;</code> و <code>&amp;#39;</code>.</p>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />

<h2>الكيانات الشائعة</h2>
<table>
    <thead>
        <tr><th>الحرف</th><th>الكيان</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>مسافة غير فاصلة</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>هل تحتاج إلى ترميز الأحرف المشكّلة؟</h2>
<p>ليس في الصفحات العادية. إذا حُفظت الصفحة بترميز UTF-8، فستظهر أحرف مثل é بشكل صحيح كما هي. لا تشفّرها إلا للأنظمة القديمة أو رسائل البريد الإلكتروني التي تفسدها.</p>
