{{-- html-to-jsx page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>حوّل HTML إلى JSX لـ React</h2>
<p>يعني نسخ الترميز من قالب أو أداة تصميم أو صفحة قديمة إلى مكوّن React تصحيح عشرات السمات يدويًا. الصق HTML هنا واحصل على JSX يمكنك وضعه مباشرةً في أي مكوّن.</p>

<h2>ماذا يمكنك أن تفعل به؟</h2>
<ul>
    <li>إعادة تسمية السمات: <code>class</code> إلى <code>className</code>، و<code>for</code> إلى <code>htmlFor</code>، و<code>tabindex</code> إلى <code>tabIndex</code> وغيرها.</li>
    <li>تحويل الأنماط المضمّنة إلى كائنات style.</li>
    <li>إغلاق الوسوم الفارغة ذاتيًا مثل <code>&lt;img /&gt;</code> و<code>&lt;input /&gt;</code>.</li>
    <li>تغليف عدة عناصر جذرية داخل fragment، أو داخل مكوّن كامل.</li>
</ul>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>الصق HTML في لوحة الإدخال.</li>
    <li>فعّل خيار التغليف في مكوّن إذا أردت مكوّنًا جاهزًا.</li>
    <li>انسخ JSX إلى مشروعك.</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
