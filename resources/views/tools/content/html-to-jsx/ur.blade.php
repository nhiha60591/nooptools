{{-- html-to-jsx page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React کے لیے HTML کو JSX میں تبدیل کریں</h2>
<p>کسی ٹیمپلیٹ، ڈیزائن ٹول یا پرانے صفحے سے مارک اپ کاپی کر کے React کمپوننٹ میں لانے کا مطلب ہے درجنوں ایٹری بیوٹس کو ہاتھ سے ٹھیک کرنا۔ HTML یہاں پیسٹ کریں اور ایسا JSX حاصل کریں جسے آپ سیدھا کسی کمپوننٹ میں ڈال سکیں۔</p>

<h2>آپ اس سے کیا کر سکتے ہیں؟</h2>
<ul>
    <li>ایٹری بیوٹس کے نام بدلیں: <code>class</code> کو <code>className</code>، <code>for</code> کو <code>htmlFor</code>، <code>tabindex</code> کو <code>tabIndex</code> اور بہت کچھ۔</li>
    <li>inline اسٹائلز کو style آبجیکٹس میں تبدیل کریں۔</li>
    <li>void ٹیگز جیسے <code>&lt;img /&gt;</code> اور <code>&lt;input /&gt;</code> کو self-closing بنائیں۔</li>
    <li>ایک سے زیادہ روٹ عناصر کو fragment میں، یا پورے کمپوننٹ میں لپیٹیں۔</li>
</ul>

<h2>اسے کیسے استعمال کریں</h2>
<ol>
    <li>HTML کو Input پین میں پیسٹ کریں۔</li>
    <li>اگر آپ کو تیار کمپوننٹ چاہیے تو Wrap in component آن کریں۔</li>
    <li>JSX کو کاپی کر کے اپنے پروجیکٹ میں ڈالیں۔</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
