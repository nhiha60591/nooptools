{{-- css-validator page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>اپنی CSS میں غلطیاں چیک کریں</h2>
<p>property کے نام میں ٹائپنگ کی غلطی یا غلط value ہو تو براؤزر خاموشی سے وہ لائن چھوڑ دیتا ہے۔ یہ ویلیڈیٹر ہر مسئلے کو اس کے لائن نمبر کے ساتھ دکھاتا ہے، تاکہ آپ اسے production تک پہنچنے سے پہلے ٹھیک کر سکیں۔</p>

<h2>CSS ویلیڈیٹر کیا چیک کرتا ہے؟</h2>
<ul>
    <li>نامعلوم properties، جیسے <code>color</code> کی جگہ <code>colr</code>۔</li>
    <li>غلط values، جیسے <code>width: 10 px</code> یا <code>margin</code> کے لیے ضرورت سے زیادہ values۔</li>
    <li>غلط selectors اور بغیر selector والے rules۔</li>
    <li>غائب یا اضافی braces، اور نامعلوم at-rules۔</li>
    <li>جدید CSS: custom properties، nesting، <code>@layer</code>، <code>@container</code> اور بہت کچھ۔</li>
</ul>

<h2>CSS کو ویلیڈیٹ کیسے کریں</h2>
<ol>
    <li>اپنی stylesheet کو Input پین میں پیسٹ کریں، یا کوئی <code>.css</code> فائل کھولیں۔</li>
    <li>رپورٹ پڑھیں: ہر مسئلے کے ساتھ اس کا لائن نمبر دکھایا جاتا ہے۔</li>
    <li>اپنے ایڈیٹر میں ان لائنوں کو ٹھیک کریں اور تصدیق کے لیے دوبارہ پیسٹ کریں۔</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
