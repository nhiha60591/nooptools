{{-- xml-viewer page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML کو درخت کی شکل میں دیکھیں</h2>
<p>بڑی XML فائلیں، جیسے فیڈز، SOAP responses اور کنفیگ فائلیں، متن کی صورت میں پڑھنا مشکل ہوتا ہے۔ انہیں یہاں پیسٹ کریں تاکہ elements کو درخت کی شکل میں دیکھ سکیں، کوئی بھی tag، attribute یا ویلیو تلاش کر سکیں، اور کسی node کا path کاپی کر سکیں۔</p>

<h2>اس XML ویور سے آپ کیا کر سکتے ہیں؟</h2>
<ul>
    <li>elements کو کھولیں اور بند کریں، یا سب کو ایک ساتھ کھولیں اور سمیٹیں۔</li>
    <li>attributes کو child elements کے ساتھ <code>@name</code> keys کی صورت میں دیکھیں۔</li>
    <li>tags، attributes اور متن میں تلاش کریں۔ ملنے والے نتائج نمایاں ہو کر سامنے آ جاتے ہیں۔</li>
    <li>کسی node پر کلک کر کے اس کا path کاپی کریں، جیسے <code>$.catalog.book[0].title</code>۔</li>
    <li>XML کو صاف ستھری indentation کے ساتھ کاپی یا ڈاؤن لوڈ کریں۔ غلطیوں کی صورت میں لائن اور کالم دکھایا جاتا ہے۔</li>
</ul>

<h2>XML کیسے دیکھیں</h2>
<ol>
    <li>XML کو Input پین میں پیسٹ کریں، یا Open file پر کلک کریں۔</li>
    <li>دائیں جانب درخت دیکھیں اور اپنی ضرورت کے nodes کھولیں۔</li>
    <li>کوئی tag یا ویلیو تلاش کریں، یا کسی قطار پر کلک کر کے اس کا path دیکھیں۔</li>
    <li>فارمیٹ شدہ XML کاپی یا ڈاؤن لوڈ کریں۔</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
