{{-- paypal-fee-calculator page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal فیس دونوں طرح سے کیلکولیٹ کریں</h2>
<p>معلوم کریں کہ PayPal کسی ادائیگی میں سے کتنا کاٹتا ہے، یا کتنی رقم مانگیں تاکہ فیس کے بعد آپ کو پوری مطلوبہ رقم ملے۔</p>

<h2>استعمال کا طریقہ</h2>
<ol>
    <li><strong>Settings</strong> کے تحت <strong>Mode</strong> منتخب کریں: "Fee on amount" یا "Amount to request"۔</li>
    <li><strong>ادائیگی کی رقم</strong> درج کریں، یا <strong>وہ رقم جو آپ وصول کرنا چاہتے ہیں</strong> درج کریں۔</li>
    <li><strong>Payment type</strong> منتخب کریں، اور کسی دوسرے ملک سے آنے والی ادائیگیوں کے لیے <strong>International</strong> آن کریں۔</li>
    <li>فیس اور وہ رقم دیکھیں جو آپ کو ملے گی یا جو آپ کو مانگنی چاہیے۔</li>
</ol>

<h2>PayPal فیسیں ایک نظر میں (US)</h2>
<table>
    <thead>
        <tr><th>ادائیگی کی قسم</th><th>فیس</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>کارڈ ادائیگی</td><td>2.99% + 0.49</td></tr>
        <tr><td>اشیا اور خدمات</td><td>2.99%</td></tr>
        <tr><td>بین الاقوامی ادائیگیاں</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>کرنسی کنورژن فیس شامل نہیں ہیں۔</p>

<h2>عملی مثال</h2>
<p>ایک گاہک PayPal Checkout کے ذریعے 100.00 ادا کرتا ہے۔ PayPal 3.98 رکھ لیتا ہے، اس لیے آپ کے اکاؤنٹ میں 96.02 پہنچتے ہیں۔ پوری 100.00 رقم وصول کرنے کے لیے اس کے بجائے 104.12 مانگیں۔</p>
<x-calculator-example :tool="$tool" />
