{{-- case-converter page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>متن کو مختلف نیمنگ کیسز میں تبدیل کریں</h2>
<p>ویری ایبلز، کالمز اور کیز کے نام سیکنڈوں میں بدلیں۔ ہر لائن میں ایک نام پیسٹ کریں اور سب کو ایک ساتھ camelCase، snake_case، kebab-case یا کسی اور کیس میں تبدیل کریں۔ یہ کنورٹر ملے جلے ان پٹ میں بھی الفاظ کو درست طریقے سے الگ کرتا ہے، جیسے <code>getUserByID</code> یا <code>HTTP response</code>۔</p>

<h2>اس کیس کنورٹر سے آپ کیا کر سکتے ہیں؟</h2>
<ul>
    <li>camelCase، PascalCase، snake_case، kebab-case، CONSTANT_CASE، Title Case، Sentence case، lowercase یا UPPERCASE میں تبدیل کریں۔</li>
    <li>پوری فہرست ایک ساتھ تبدیل کریں: ہر لائن الگ سے تبدیل ہوتی ہے۔</li>
    <li>کسی بھی زبان کا متن استعمال کریں، اعراب والے حروف سمیت۔</li>
</ul>

<h2>کیس کیسے تبدیل کریں</h2>
<ol>
    <li>اپنا متن Input پین میں پیسٹ کریں، ہر لائن میں ایک نام۔</li>
    <li>کیس منتخب کریں۔</li>
    <li>نتیجہ کاپی کریں۔</li>
</ol>

<h2>نیمنگ کیسز ایک نظر میں</h2>
<table>
    <thead><tr><th>کیس</th><th>مثال</th><th>عام استعمال</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript اور Java کے ویری ایبلز</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>کلاس اور کمپوننٹ کے نام</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python، Ruby اور ڈیٹابیس کالمز</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLs، CSS کلاسز اور فائلوں کے نام</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>کانسٹنٹس اور انوائرنمنٹ ویری ایبلز</td></tr>
    </tbody>
</table>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
