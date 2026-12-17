{{-- html-to-jsx page content (fa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تبدیل HTML به JSX برای React</h2>
<p>کپی کردن مارک‌آپ از یک قالب، ابزار طراحی یا یک صفحهٔ قدیمی و وارد کردن آن در یک کامپوننت React یعنی اصلاح دستی ده‌ها ویژگی. HTML خود را اینجا وارد کنید تا JSX آماده‌ای دریافت کنید که مستقیم در کامپوننت قرار می‌گیرد.</p>

<h2>با آن چه کارهایی می‌توانید انجام دهید؟</h2>
<ul>
    <li>تغییر نام ویژگی‌ها: <code>class</code> به <code>className</code>، <code>for</code> به <code>htmlFor</code>، <code>tabindex</code> به <code>tabIndex</code> و موارد دیگر.</li>
    <li>تبدیل استایل‌های درون‌خطی به شیٔ‌های style.</li>
    <li>بستن خودکار تگ‌های بدون محتوا مانند <code>&lt;img /&gt;</code> و <code>&lt;input /&gt;</code>.</li>
    <li>قرار دادن چند عنصر ریشه در یک فragment یا در یک کامپوننت کامل.</li>
</ul>

<h2>نحوهٔ استفاده</h2>
<ol>
    <li>HTML را در بخش ورودی (Input) قرار دهید.</li>
    <li>اگر کامپوننت آماده می‌خواهید، گزینهٔ Wrap in component را فعال کنید.</li>
    <li>JSX را کپی کرده و در پروژهٔ خود قرار دهید.</li>
</ol>

<h2>نمونه</h2>
<x-tool-example :tool="$tool" />
