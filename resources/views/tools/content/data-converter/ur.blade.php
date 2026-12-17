{{-- data-converter page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON، YAML، XML اور CSV کے درمیان تبدیلی</h2>
<p>کوئی اسکرپٹ لکھے بغیر ڈیٹا کو ایک فارمیٹ سے دوسرے میں منتقل کریں۔ JSON API کے جواب کو کنفیگ فائل کے لیے YAML میں، CSV ایکسپورٹ کو اپنی ایپ کے لیے JSON میں، یا XML فیڈ کو قابلِ استعمال JSON میں تبدیل کریں۔</p>

<h2>اس کنورٹر سے آپ کیا کر سکتے ہیں؟</h2>
<ul>
    <li>JSON، YAML، XML اور CSV کے درمیان کسی بھی سمت میں تبدیل کریں۔</li>
    <li>Swap پر کلک کر کے آؤٹ پٹ کو دوبارہ ان پٹ بنائیں اور سمت الٹ دیں۔</li>
    <li>CSV اور XML کے نمبر اور true/false ویلیوز JSON اور YAML میں اصل نمبرز اور booleans کے طور پر حاصل کریں۔</li>
    <li>CSV فائل خراب ہونے پر row نمبر کے ساتھ واضح ایرر دیکھیں۔</li>
    <li>نتیجہ درست ایکسٹینشن کے ساتھ ڈاؤن لوڈ کریں۔</li>
</ul>

<h2>ڈیٹا کیسے تبدیل کریں</h2>
<ol>
    <li>اپنا ڈیٹا Input پین میں پیسٹ کریں، یا Open file پر کلک کریں۔</li>
    <li>From اور To فارمیٹس منتخب کریں۔</li>
    <li>نتیجہ کاپی کریں یا ڈاؤن لوڈ کریں۔</li>
</ol>

<h2>مجھے کون سا فارمیٹ استعمال کرنا چاہیے؟</h2>
<table>
    <thead><tr><th>فارمیٹ</th><th>کس کے لیے بہترین</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs اور ویب ایپس</td></tr>
        <tr><td>YAML</td><td>وہ کنفیگ فائلیں جنہیں لوگ ایڈٹ کرتے ہیں، جیسے Docker Compose، Kubernetes اور CI پائپ لائنز</td></tr>
        <tr><td>XML</td><td>پرانی APIs، فیڈز اور attributes والی دستاویزات</td></tr>
        <tr><td>CSV</td><td>Excel اور Google Sheets جیسی اسپریڈشیٹس کے لیے جدولیں</td></tr>
    </tbody>
</table>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
