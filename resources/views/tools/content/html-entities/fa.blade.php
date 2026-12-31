{{-- html-entities page content (fa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>نمایش امن کد و نمادها در HTML</h2>
<p>از این ابزار برای قرار دادن نمونه کد در یک پست وبلاگ استفاده کنید، یا برای مرتب کردن متنی که پر از کدهایی مانند <code>&amp;amp;</code> و <code>&amp;#39;</code> است.</p>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />

<h2>Entityهای رایج</h2>
<table>
    <thead>
        <tr><th>نویسه</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>فاصله بدون شکست خط</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>آیا لازم است حروف دارای نشانه را رمزگذاری کنید؟</h2>
<p>در یک صفحه معمولی نه. اگر صفحه با UTF-8 ذخیره شده باشد، حروفی مانند é همان‌طور که هستند درست نمایش داده می‌شوند. فقط برای سیستم‌های قدیمی یا ایمیل‌هایی که آن‌ها را خراب می‌کنند، رمزگذاری کنید.</p>
