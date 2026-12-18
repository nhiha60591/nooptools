{{-- shopify-fee-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Alamin ang iyong mga Shopify fee bago magtakda ng presyo</h2>
<p>Bawat order sa Shopify ay may payment fee na nakadepende sa iyong plano at payment provider. Maglagay ng isang order para makita ang mga bayad, ang iyong tubo, ang iyong margin at ang iyong break-even na presyo.</p>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Presyo ng item</strong> at ang <strong>Singil sa shipping</strong> sa customer.</li>
    <li>Ilagay ang <strong>Mga gastos mo</strong> para sa produkto, packaging at postage.</li>
    <li>Sa ilalim ng <strong>Settings</strong>, piliin ang iyong <strong>Plano</strong> at kung paano nagbabayad ang mga customer sa <strong>Payments</strong>.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Mga Shopify fee sa isang tingin (US, mga online order)</h2>
<table>
    <thead>
        <tr><th>Plano</th><th>Shopify Payments</th><th>Bayad ng third-party</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2.9% + 0.30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2.7% + 0.30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2.5% + 0.30</td><td>0.6%</td></tr>
    </tbody>
</table>
<p>Sa PayPal, idinaragdag sa bayad ng third-party ang sarili nitong bayad na 3.49% + 0.49. Hindi kasama ang buwanang presyo ng iyong plano, mga app at mga rate para sa in-person.</p>

<h2>Halimbawang kalkulasyon</h2>
<p>Ang isang tindahan sa planong Basic na gumagamit ng Shopify Payments ay nagbebenta ng item sa halagang 40.00 na may libreng shipping. Ang gastos sa item ay 15.00. Ang bayad sa card ay 1.46, kaya ang matitirang tubo ay 23.54.</p>
<x-calculator-example :tool="$tool" />

<h2>Mga tip para mas malaki ang maiuwi mo sa bawat benta</h2>
<ul>
    <li>Iniiwasan ng Shopify Payments nang buo ang bayad ng third-party.</li>
    <li>Mas mababa ang mga rate sa mas mataas na plano, pero kumikita ka lang dito kapag sapat na ang benta mo para sa mas mataas nitong buwanang presyo.</li>
    <li>Hatiin ang buwanang presyo ng iyong plano sa bilang ng iyong mga order para makita ang gastos nito kada order.</li>
</ul>
