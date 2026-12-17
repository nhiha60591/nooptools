{{-- url-encoder page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URLs کو انکوڈ اور ڈیکوڈ کریں</h2>
<p>URLs میں صرف محدود حروف استعمال ہو سکتے ہیں۔ اسپیس، اعراب والے حروف اور <code>&amp;</code> یا <code>=</code> جیسی علامات کو percent-encode کرنا ضروری ہے، مثال کے طور پر اسپیس <code>%20</code> بن جاتی ہے۔ اس ٹول سے query string کی ویلیوز انکوڈ کریں، یا کسی انکوڈ شدہ URL کو پڑھنے کے لیے ڈیکوڈ کریں۔</p>

<h2>آپ اس ٹول سے کیا کر سکتے ہیں؟</h2>
<ul>
    <li>ایک ویلیو (URL component) یا پورا URL انکوڈ کریں۔</li>
    <li>percent-encoded ٹیکسٹ ڈیکوڈ کریں، بشمول فارم ڈیٹا میں اسپیس کے لیے استعمال ہونے والا <code>+</code>۔</li>
    <li>پوری فہرست انکوڈ یا ڈیکوڈ کریں: ہر لائن الگ سے پروسیس ہوتی ہے۔</li>
    <li>ابھی کیے گئے عمل کو الٹنے کے لیے Swap پر کلک کریں۔</li>
</ul>

<h2>URL کو انکوڈ یا ڈیکوڈ کیسے کریں</h2>
<ol>
    <li>اپنا ٹیکسٹ یا URL ان پٹ والے خانے میں پیسٹ کریں۔</li>
    <li>Encode یا Decode منتخب کریں، اور URL component یا Full URL چنیں۔</li>
    <li>نتیجہ کاپی کر لیں۔</li>
</ol>

<h2>URL component یا پورا URL؟</h2>
<p>URL کے اندر رکھی جانے والی کسی ویلیو کے لیے، جیسے سرچ کا لفظ، <strong>URL component</strong> منتخب کریں: یہ <code>/</code>، <code>?</code> اور <code>&amp;</code> سمیت ہر خاص حرف کو انکوڈ کرتا ہے۔ پورے ایڈریس کے لیے <strong>Full URL</strong> منتخب کریں: یہ وہ حروف برقرار رکھتا ہے جو URL کا ڈھانچہ بناتے ہیں، تاکہ لنک کام کرتا رہے۔</p>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
