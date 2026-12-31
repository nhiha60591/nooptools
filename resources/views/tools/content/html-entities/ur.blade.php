{{-- html-entities page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML میں کوڈ اور علامات کو محفوظ طریقے سے دکھائیں</h2>
<p>اس ٹول کو بلاگ پوسٹ میں کوڈ کا نمونہ شامل کرنے کے لیے استعمال کریں، یا ایسے متن کو صاف کرنے کے لیے جس میں <code>&amp;amp;</code> اور <code>&amp;#39;</code> جیسے کوڈ بھرے ہوں۔</p>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />

<h2>عام اینٹیٹیز</h2>
<table>
    <thead>
        <tr><th>حرف</th><th>اینٹیٹی</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>نان بریکنگ اسپیس</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>کیا آپ کو accents انکوڈ کرنے کی ضرورت ہے؟</h2>
<p>عام صفحے پر نہیں۔ اگر صفحہ UTF-8 میں محفوظ ہو تو é جیسے حروف جیسے ہیں ویسے ہی درست دکھائی دیتے ہیں۔ انہیں صرف پرانے سسٹمز یا ان ای میلز کے لیے انکوڈ کریں جو انہیں خراب کر دیتی ہیں۔</p>
