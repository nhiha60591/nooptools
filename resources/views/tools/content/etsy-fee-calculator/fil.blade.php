{{-- etsy-fee-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tingnan kung magkano ang matitira sa iyo sa bawat benta sa Etsy</h2>
<p>Kumukuha ang Etsy ng ilang maliliit na bayad sa bawat order, at mabilis itong lumalaki kapag pinagsama. Maglagay ng isang produkto at ipapakita ng calculator ang bawat bayad, ang tubo mo, ang margin mo at ang pinakamababang presyo na sakop pa rin ang mga gastos mo.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Presyo ng item</strong> na binabayaran ng buyer para sa produkto.</li>
    <li>Ilagay ang <strong>Singil sa shipping</strong> sa buyer, o 0 kung libre ang shipping.</li>
    <li>Ilagay ang <strong>Mga gastos mo</strong>: materyales, packaging at ang postage na binabayaran mo.</li>
    <li>Sa ilalim ng <strong>Settings</strong>, piliin ang <strong>Bansa ng shop</strong> at kung galing ang benta sa <strong>Offsite Ads</strong>.</li>
    <li>Tingnan ang tubo, margin, mga bayad at break-even na presyo mo. Nag-a-update ang mga ito habang nagta-type ka.</li>
</ol>

<h2>Mga bayad sa Etsy sa madaling tingin</h2>
<table>
    <thead>
        <tr><th>Bayad</th><th>Rate</th><th>Ipinapataw sa</th></tr>
    </thead>
    <tbody>
        <tr><td>Listing fee</td><td>0.20 USD</td><td>Bawat naibentang item</td></tr>
        <tr><td>Transaction fee</td><td>6.5%</td><td>Presyo ng item + shipping</td></tr>
        <tr><td>Payment processing (US, Canada, Australia)</td><td>3% + 0.25</td><td>Kabuuan ng order</td></tr>
        <tr><td>Payment processing (UK)</td><td>4% + 0.20</td><td>Kabuuan ng order</td></tr>
        <tr><td>Payment processing (EU)</td><td>4% + 0.30</td><td>Kabuuan ng order</td></tr>
        <tr><td>Offsite Ads</td><td>15%, o 12% para sa mga shop na lampas 10,000 USD kada taon</td><td>Mga order mula sa ad, hanggang 100 kada order</td></tr>
    </tbody>
</table>
<p>Hindi kasama ang regulatory operating fees, currency conversion at sales tax.</p>

<h2>Halimbawang kalkulasyon</h2>
<p>Nagbebenta ang isang shop sa US ng item sa halagang 25.00 at naniningil ng 5.00 para sa shipping. Ang materyales, packaging at postage ay nagkakahalaga ng 12.00. Umaabot sa 3.30 ang mga bayad ng Etsy, mga 11% ng order, kaya 14.70 ang tubo.</p>
<x-calculator-example :tool="$tool" />

<h2>Mga tip para mas malaki ang matira sa bawat benta</h2>
<ul>
    <li>Naniningil din ang Etsy ng bayad sa shipping, kaya isama ang totoong postage sa <strong>Mga gastos mo</strong>.</li>
    <li>Suriin ang margin mo nang naka-on ang Offsite Ads bago magtakda ng presyo.</li>
    <li>Huwag magpresyo nang mas mababa sa break-even na presyo, dahil malulugi ka sa bawat benta.</li>
</ul>
