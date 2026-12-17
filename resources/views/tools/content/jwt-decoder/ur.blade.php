{{-- jwt-decoder page content (ur). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token ڈیکوڈ کریں</h2>
<p>JWT کے تین Base64URL حصے ہوتے ہیں جو نقطوں سے الگ ہوتے ہیں: ایک ہیڈر، claims پر مشتمل ایک پے لوڈ، اور ایک دستخط۔ ٹوکن پیسٹ کریں تاکہ اس کا ہیڈر اور پے لوڈ فارمیٹ شدہ JSON کی صورت میں پڑھ سکیں اور دیکھ سکیں کہ اس کی میعاد کب ختم ہوتی ہے۔</p>

<h2>اس JWT ڈیکوڈر سے آپ کیا کر سکتے ہیں؟</h2>
<ul>
    <li>ہیڈر (الگورتھم اور ٹوکن کی قسم) اور پے لوڈ کو فارمیٹ شدہ JSON کی صورت میں پڑھیں۔</li>
    <li>جاری ہونے کا وقت، اس سے پہلے نہیں اور میعاد ختم ہونے کا وقت آسانی سے پڑھی جانے والی تاریخوں کی صورت میں دیکھیں، ساتھ ہی واضح طور پر معلوم کریں کہ میعاد ختم ہو چکی ہے یا ٹوکن ابھی درست ہے۔</li>
    <li>پورا <code>Authorization</code> ہیڈر پیسٹ کریں: <code>Bearer</code> سابقہ خود بخود ہٹا دیا جاتا ہے۔</li>
</ul>

<h2>JWT کیسے ڈیکوڈ کریں</h2>
<ol>
    <li>ٹوکن کو Input پین میں پیسٹ کریں، یا Sample پر کلک کریں۔</li>
    <li>Output پین میں ہیڈر، پے لوڈ اور وقت کے کلیمز پڑھیں۔</li>
</ol>

<h2>عام JWT claims</h2>
<table>
    <thead><tr><th>Claim</th><th>مطلب</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: ٹوکن کس کے بارے میں ہے، عموماً یوزر ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: ٹوکن کس نے بنایا</td></tr>
        <tr><td><code>aud</code></td><td>Audience: ٹوکن کس کے لیے ہے</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: ٹوکن کب بنایا گیا</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: اس وقت سے پہلے ٹوکن درست نہیں</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: اس وقت کے بعد ٹوکن درست نہیں</td></tr>
    </tbody>
</table>
