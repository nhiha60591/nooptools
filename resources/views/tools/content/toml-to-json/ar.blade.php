{{-- toml-to-json page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تحويل TOML إلى JSON</h2>
<p>اقرأ ملف إعدادات TOML من شيفرة لا تتعامل إلا مع JSON، أو افحص ملف Cargo.toml أو pyproject.toml كبيانات عادية. الصق TOML واحصل على JSON منسّق.</p>

<h2>ماذا يمكنك أن تفعل به؟</h2>
<ul>
    <li>تحويل الجداول والجداول المتداخلة ومصفوفات الجداول.</li>
    <li>تحويل تواريخ وأوقات TOML إلى سلاسل نصية بصيغة ISO 8601.</li>
    <li>عرض الأخطاء مع رقم السطر والعمود.</li>
    <li>اختيار مسافتين أو 4 مسافات أو علامات جدولة لمسافة البادئة في JSON.</li>
</ul>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>الصق TOML في لوحة الإدخال، أو افتح ملف <code>.toml</code>.</li>
    <li>اختر مسافة البادئة.</li>
    <li>انسخ JSON أو نزّله.</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
