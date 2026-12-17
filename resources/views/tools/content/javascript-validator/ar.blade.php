{{-- javascript-validator page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>التحقق من صياغة JavaScript</h2>
<p>قد يكفي قوس أو فاصلة مفقودة لتعطيل صفحة كاملة. الصق سكربتًا أو مقتطفًا من تذكرة دعم أو ملف إعدادات مكتوبًا بلغة JavaScript، واعرف الموضع الدقيق لخطأ الصياغة.</p>

<h2>ماذا يمكنك أن تفعل بها؟</h2>
<ul>
    <li>تحقق من JavaScript الحديثة، بما في ذلك الأصناف (classes) وasync/await والتسلسل الاختياري (optional chaining) والوحدات.</li>
    <li>اكتشف الوحدات (import/export) تلقائيًا، أو اختر بنفسك بين «وحدة (module)» و«سكربت (script)».</li>
    <li>اعرف السطر والعمود مع مؤشر يحدد موضع الخطأ.</li>
    <li>اعمل بأمان: يُحلَّل الكود فقط ولا يُشغَّل أبدًا.</li>
</ul>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>الصق كود JavaScript في لوحة الإدخال، أو افتح ملف <code>.js</code>.</li>
    <li>اترك نوع المصدر على «تلقائي»، أو اختر «وحدة (module)» أو «سكربت (script)».</li>
    <li>أصلح السطر المُشار إليه ثم تحقق مرة أخرى.</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
