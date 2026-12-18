{{-- paypal-fee-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kalkulahin ang mga bayarin ng PayPal sa dalawang direksyon</h2>
<p>Alamin kung magkano ang kinukuha ng PayPal sa isang bayad, o kung magkano ang dapat hingin para matanggap mo ang buong halaga pagkatapos ng mga bayarin.</p>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Sa ilalim ng <strong>Settings</strong>, pumili ng <strong>Mode</strong>: "Fee on amount" o "Amount to request".</li>
    <li>Ilagay ang <strong>Halaga ng bayad</strong>, o ang <strong>Halagang gusto mong matanggap</strong>.</li>
    <li>Piliin ang <strong>Uri ng bayad</strong>, at i-on ang <strong>International</strong> para sa mga bayad mula sa ibang bansa.</li>
    <li>Basahin ang singil at ang halagang matatanggap mo o dapat mong hilingin.</li>
</ol>

<h2>Mga bayarin ng PayPal sa madaling tingin (US)</h2>
<table>
    <thead>
        <tr><th>Uri ng bayad</th><th>Singil</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>Bayad gamit ang card</td><td>2.99% + 0.49</td></tr>
        <tr><td>Mga produkto at serbisyo</td><td>2.99%</td></tr>
        <tr><td>Mga international na bayad</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>Hindi kasama ang mga singil sa pagpapalit ng currency.</p>

<h2>Halimbawa</h2>
<p>Nagbayad ang isang customer ng 100.00 sa pamamagitan ng PayPal Checkout. Kukuha ang PayPal ng 3.98, kaya 96.02 ang makakarating sa account mo. Para matanggap ang buong 100.00, humiling ng 104.12.</p>
<x-calculator-example :tool="$tool" />
