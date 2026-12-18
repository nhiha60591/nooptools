{{-- paypal-fee-calculator page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>חישוב עמלות PayPal בשני הכיוונים</h2>
<p>גלו כמה PayPal לוקחת מתשלום, או כמה לבקש כדי לקבל את הסכום המלא לאחר העמלות.</p>

<h2>איך משתמשים</h2>
<ol>
    <li>תחת <strong>הגדרות</strong>, בחרו <strong>מצב</strong>: "עמלה על סכום" או "סכום לבקשה".</li>
    <li>הזינו את <strong>סכום התשלום</strong>, או את <strong>הסכום שברצונכם לקבל</strong>.</li>
    <li>בחרו את <strong>סוג התשלום</strong>, והפעילו את <strong>בינלאומי</strong> עבור תשלומים ממדינה אחרת.</li>
    <li>קראו את העמלה ואת הסכום שתקבלו או שעליכם לבקש.</li>
</ol>

<h2>עמלות PayPal בקצרה (ארה"ב)</h2>
<table>
    <thead>
        <tr><th>סוג תשלום</th><th>עמלה</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>תשלום בכרטיס</td><td>2.99% + 0.49</td></tr>
        <tr><td>מוצרים ושירותים</td><td>2.99%</td></tr>
        <tr><td>תשלומים בינלאומיים</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>עמלות המרת מטבע אינן כלולות.</p>

<h2>דוגמה מחושבת</h2>
<p>לקוח משלם 100.00 דרך PayPal Checkout. PayPal לוקחת 3.98, כך ש-96.02 מגיעים לחשבון שלכם. כדי לקבל את מלוא ה-100.00, בקשו במקום זאת 104.12.</p>
<x-calculator-example :tool="$tool" />
