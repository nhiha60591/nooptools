{{-- json-to-toml page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تحويل JSON إلى TOML</h2>
<p>هل تحتاج إلى ملف إعدادات بصيغة TOML لكن بياناتك بصيغة JSON؟ الصقها هنا. تتحوّل الكائنات المتداخلة إلى جداول TOML، وتتحوّل قوائم الكائنات إلى مصفوفات جداول.</p>

<h2>ماذا يمكنك أن تفعل به؟</h2>
<ul>
    <li>تحويل الكائنات المتداخلة إلى <code>[tables]</code>.</li>
    <li>تحويل قوائم الكائنات إلى <code>[[arrays of tables]]</code>.</li>
    <li>تجاهل القيم الفارغة (null)، إذ لا تدعمها صيغة TOML.</li>
    <li>تنزيل النتيجة كملف <code>.toml</code>.</li>
</ul>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>الصق كائن JSON في لوحة الإدخال.</li>
    <li>راجع ناتج TOML.</li>
    <li>انسخه أو نزّله.</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
