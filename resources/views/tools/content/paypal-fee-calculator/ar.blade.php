{{-- paypal-fee-calculator page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>احسب رسوم PayPal في الاتجاهين</h2>
<p>اعرف كم تقتطع PayPal من الدفعة، أو كم تطلب لتستلم المبلغ كاملًا بعد خصم الرسوم.</p>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>ضمن <strong>الإعدادات</strong>، اختر <strong>الوضع</strong>: "الرسوم على المبلغ" أو "المبلغ المطلوب".</li>
    <li>أدخل <strong>مبلغ الدفع</strong>، أو <strong>المبلغ الذي تريد استلامه</strong>.</li>
    <li>اختر <strong>نوع الدفع</strong>، وفعّل <strong>دولي</strong> للمدفوعات الواردة من بلد آخر.</li>
    <li>اقرأ الرسوم والمبلغ الذي ستستلمه أو الذي يجب أن تطلبه.</li>
</ol>

<h2>رسوم PayPal في لمحة (الولايات المتحدة)</h2>
<table>
    <thead>
        <tr><th>نوع الدفع</th><th>الرسوم</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>الدفع بالبطاقة</td><td>2.99% + 0.49</td></tr>
        <tr><td>السلع والخدمات</td><td>2.99%</td></tr>
        <tr><td>المدفوعات الدولية</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>رسوم تحويل العملات غير مشمولة.</p>

<h2>مثال تطبيقي</h2>
<p>يدفع عميل 100.00 عبر PayPal Checkout. تقتطع PayPal مبلغ 3.98، فيصل إلى حسابك 96.02. لتستلم 100.00 كاملة، اطلب 104.12 بدلًا من ذلك.</p>
<x-calculator-example :tool="$tool" />
