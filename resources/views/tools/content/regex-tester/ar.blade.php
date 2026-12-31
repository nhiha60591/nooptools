{{-- regex-tester page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>جرّب النمط قبل استخدامه</h2>
<p>اكتب تعبيرًا نمطيًا ونصًّا لترى فورًا ما يطابقه. يظهر كل تطابق مظللًا ومدرجًا مع موضعه ومجموعاته.</p>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>اكتب النمط بدون شرطات مائلة، وفعّل الخيارات (flags) التي تحتاجها.</li>
    <li>الصق النص المراد البحث فيه.</li>
    <li>يمكنك اختياريًا ملء حقل <strong>استبدال بـ</strong> لمعاينة النص بعد الاستبدال.</li>
</ol>

<h2>مرجع سريع</h2>
<table>
    <thead>
        <tr><th>النمط</th><th>ما يطابقه</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>رقم</td></tr>
        <tr><td><code>\w</code></td><td>حرف من a إلى z أو رقم أو شرطة سفلية</td></tr>
        <tr><td><code>\s</code></td><td>مسافة أو علامة جدولة أو فاصل سطر</td></tr>
        <tr><td><code>.</code></td><td>أي حرف عدا فاصل السطر</td></tr>
        <tr><td><code>a*</code></td><td>صفر مرة أو أكثر</td></tr>
        <tr><td><code>a+</code></td><td>مرة واحدة أو أكثر</td></tr>
        <tr><td><code>a?</code></td><td>صفر أو مرة واحدة</td></tr>
        <tr><td><code>[abc]</code></td><td>أحد هذه الأحرف</td></tr>
        <tr><td><code>(abc)</code></td><td>مجموعة يمكنك إعادة استخدامها بالصيغة <code>$1</code></td></tr>
        <tr><td><code>^</code> و <code>$</code></td><td>بداية النص ونهايته، أو بداية كل سطر ونهايته عند تفعيل الخيار m</td></tr>
    </tbody>
</table>
