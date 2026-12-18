{{-- paypal-fee-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal komissiyalarını hər iki istiqamətdə hesablayın</h2>
<p>PayPal-ın ödənişdən nə qədər tutduğunu və ya komissiyalardan sonra tam məbləği almaq üçün nə qədər tələb etməli olduğunuzu öyrənin.</p>

<h2>İstifadə qaydası</h2>
<ol>
    <li><strong>Parametrlər</strong> bölməsində <strong>Rejim</strong> seçin: "Məbləğdən komissiya" və ya "Tələb ediləcək məbləğ".</li>
    <li><strong>Ödəniş məbləğini</strong> və ya <strong>Almaq istədiyiniz məbləği</strong> daxil edin.</li>
    <li><strong>Ödəniş növünü</strong> seçin, başqa ölkədən gələn ödənişlər üçün isə <strong>Beynəlxalq</strong> seçimini aktiv edin.</li>
    <li>Komissiyanı və aldığınız ya tələb etməli olduğunuz məbləği oxuyun.</li>
</ol>

<h2>PayPal komissiyalarına qısa baxış (ABŞ)</h2>
<table>
    <thead>
        <tr><th>Ödəniş növü</th><th>Komissiya</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Kartla ödəniş</td><td>2,99% + 0,49</td></tr>
        <tr><td>Mallar və xidmətlər</td><td>2,99%</td></tr>
        <tr><td>Beynəlxalq ödənişlər</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Valyuta konvertasiyası komissiyaları daxil deyil.</p>

<h2>Nümunə hesablama</h2>
<p>Müştəri PayPal Checkout vasitəsilə 100,00 ödəyir. PayPal 3,98 tutur, beləliklə hesabınıza 96,02 daxil olur. Tam 100,00 almaq üçün əvəzinə 104,12 tələb edin.</p>
<x-calculator-example :tool="$tool" />
