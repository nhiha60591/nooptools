{{-- paypal-fee-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal komissiyalarini ikki yo'nalishda hisoblang</h2>
<p>PayPal to'lovdan qancha ushlab qolishini yoki komissiyalardan keyin to'liq summani olish uchun qancha so'rash kerakligini ko'ring.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li><strong>Sozlamalar</strong> bo'limida <strong>Rejim</strong>ni tanlang: "Summadan komissiya" yoki "So'raladigan summa".</li>
    <li><strong>To'lov summasi</strong>ni yoki <strong>Olmoqchi bo'lgan summangiz</strong>ni kiriting.</li>
    <li><strong>To'lov turi</strong>ni tanlang, boshqa mamlakatdan kelgan to'lovlar uchun esa <strong>Xalqaro</strong> variantini yoqing.</li>
    <li>Komissiyani hamda siz olaydigan yoki so'rashingiz kerak bo'lgan summani ko'ring.</li>
</ol>

<h2>PayPal komissiyalari bir qarashda (AQSh)</h2>
<table>
    <thead>
        <tr><th>To'lov turi</th><th>Komissiya</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>Karta orqali to'lov</td><td>2.99% + 0.49</td></tr>
        <tr><td>Tovarlar va xizmatlar</td><td>2.99%</td></tr>
        <tr><td>Xalqaro to'lovlar</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>Valyuta konvertatsiyasi komissiyalari kiritilmagan.</p>

<h2>Hisoblash namunasi</h2>
<p>Mijoz PayPal Checkout orqali 100.00 to'laydi. PayPal 3.98 ushlab qoladi, shuning uchun hisobingizga 96.02 tushadi. To'liq 100.00 olish uchun uning o'rniga 104.12 so'rang.</p>
<x-calculator-example :tool="$tool" />
