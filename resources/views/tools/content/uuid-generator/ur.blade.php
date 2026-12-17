{{-- uuid-generator page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUID اور ULID بنائیں</h2>
<p>ڈیٹا بیس کی قطاروں، API ریسورسز، فائلوں اور ٹیسٹ ڈیٹا کے لیے منفرد ID بنائیں۔ ایک ساتھ 500 تک ID بنائیں اور انہیں فہرست کی صورت میں کاپی کریں، ہر سطر میں ایک۔</p>

<h2>اس جنریٹر سے آپ کیا کر سکتے ہیں؟</h2>
<ul>
    <li>بے ترتیب UUID v4، وقت کے لحاظ سے ترتیب والے UUID v7 یا ULID بنائیں۔</li>
    <li>ایک ساتھ 1 سے 500 تک ID بنائیں، چھوٹے یا بڑے حروف میں۔</li>
    <li>اپنے براؤزر کے محفوظ رینڈم نمبر جنریٹر سے ID حاصل کریں۔</li>
</ul>

<h2>UUID کیسے بنائیں</h2>
<ol>
    <li>قسم اور مطلوبہ تعداد منتخب کریں۔</li>
    <li>نئی کھیپ کے لیے Generate پر کلک کریں۔</li>
    <li>فہرست کاپی کریں یا اسے ٹیکسٹ فائل کے طور پر ڈاؤن لوڈ کریں۔</li>
</ol>

<h2>UUID v4، UUID v7 یا ULID؟</h2>
<table>
    <thead><tr><th>قسم</th><th>مثال</th><th>کس کے لیے بہترین</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>عام استعمال، جب ترتیب اہم نہ ہو</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>ڈیٹا بیس پرائمری کی: نئی ID پرانی کے بعد ترتیب پاتی ہیں، جس سے انڈیکس تیز رہتے ہیں</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>مختصر، ترتیب دینے کے قابل ID جو پڑھنے اور URL میں استعمال کرنے میں آسان ہیں</td></tr>
    </tbody>
</table>
