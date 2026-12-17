{{-- case-converter page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تحويل النص بين أنماط التسمية</h2>
<p>أعد تسمية المتغيرات والأعمدة والمفاتيح في ثوانٍ. الصق اسمًا واحدًا في كل سطر وحوّلها جميعًا إلى camelCase أو snake_case أو kebab-case أو أي نمط آخر. يقسّم المحوّل الكلمات بدقة حتى في المدخلات المختلطة مثل <code>getUserByID</code> أو <code>HTTP response</code>.</p>

<h2>ماذا يمكنك أن تفعل بمحوّل حالة الأحرف هذا؟</h2>
<ul>
    <li>التحويل إلى camelCase أو PascalCase أو snake_case أو kebab-case أو CONSTANT_CASE أو Title Case أو Sentence case أو الأحرف الصغيرة (lowercase) أو الأحرف الكبيرة (UPPERCASE).</li>
    <li>تحويل قائمة كاملة دفعةً واحدة: يُحوَّل كل سطر على حدة.</li>
    <li>استخدام أي لغة، بما في ذلك الأحرف ذات العلامات المميزة.</li>
</ul>

<h2>كيفية تحويل حالة الأحرف</h2>
<ol>
    <li>الصق نصك في لوحة الإدخال، اسمًا واحدًا في كل سطر.</li>
    <li>اختر النمط.</li>
    <li>انسخ النتيجة.</li>
</ol>

<h2>أنماط التسمية في لمحة</h2>
<table>
    <thead><tr><th>النمط</th><th>مثال</th><th>شائع في</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>متغيرات JavaScript وJava</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>أسماء الأصناف والمكوّنات</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python وRuby وأعمدة قواعد البيانات</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>عناوين URL وأصناف CSS وأسماء الملفات</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>الثوابت ومتغيرات البيئة</td></tr>
    </tbody>
</table>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
