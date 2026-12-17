{{-- json-to-toml page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON کو TOML میں تبدیل کریں</h2>
<p>کیا آپ کو TOML میں کنفیگ فائل چاہیے لیکن ڈیٹا JSON میں ہے؟ اسے یہاں پیسٹ کریں۔ nested آبجیکٹس TOML ٹیبلز بن جاتے ہیں اور آبجیکٹس کی فہرستیں arrays of tables بن جاتی ہیں۔</p>

<h2>آپ اس سے کیا کر سکتے ہیں؟</h2>
<ul>
    <li>nested آبجیکٹس کو <code>[tables]</code> میں تبدیل کریں۔</li>
    <li>آبجیکٹس کی فہرستوں کو <code>[[arrays of tables]]</code> میں تبدیل کریں۔</li>
    <li>null ویلیوز کو چھوڑ دیں، کیونکہ TOML انہیں سپورٹ نہیں کرتا۔</li>
    <li>نتیجہ <code>.toml</code> فائل کے طور پر ڈاؤن لوڈ کریں۔</li>
</ul>

<h2>استعمال کا طریقہ</h2>
<ol>
    <li>Input پین میں JSON آبجیکٹ پیسٹ کریں۔</li>
    <li>TOML آؤٹ پٹ چیک کریں۔</li>
    <li>اسے کاپی کریں یا ڈاؤن لوڈ کریں۔</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
