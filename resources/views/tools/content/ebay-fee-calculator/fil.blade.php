{{-- ebay-fee-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kalkulahin ang iyong eBay fees at tubo</h2>
<p>Naniningil ang eBay ng final value fee sa buong order, maliit na bayad kada order at, kung nag-promote ka ng listing, bayad sa ad. Maglagay ng isang benta para makita ang bawat bayarin at kung magkano ang mapupunta sa iyo.</p>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Presyo ng item</strong> at ang <strong>Sinisingil na shipping</strong> sa buyer.</li>
    <li>Ilagay ang <strong>Ang iyong mga gastos</strong> para sa item, packaging at postage.</li>
    <li>Sa ilalim ng <strong>Settings</strong>, tingnan ang <strong>Final value fee (%)</strong> para sa iyong category at itakda ang iyong <strong>Promoted ad rate (%)</strong>, o 0 kung walang ads.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Mabilisang tingin sa mga bayarin ng eBay (US)</h2>
<table>
    <thead>
        <tr><th>Bayarin</th><th>Rate</th><th>Sinisingil sa</th></tr>
    </thead>
    <tbody>
        <tr><td>Final value fee, karamihan ng category</td><td>13.6%</td><td>Presyo ng item + shipping, hanggang 7,500</td></tr>
        <tr><td>Final value fee na lampas 7,500</td><td>2.35%</td><td>Ang bahaging lampas 7,500</td></tr>
        <tr><td>Bayad kada order</td><td>0.30, o 0.40 kung lampas 10</td><td>Bawat order</td></tr>
        <tr><td>Promoted Listings</td><td>Ang iyong ad rate</td><td>Mga order mula sa promoted listing</td></tr>
    </tbody>
</table>
<p>Naniningil din ang eBay ng final value fee sa sales tax, na hindi kasama rito. Ang mga Store at top-rated seller ay maaaring makakuha ng mas mababang rate.</p>

<h2>Halimbawa ng kalkulasyon</h2>
<p>Naibenta ang isang item sa halagang 50.00 kasama ang 10.00 na shipping, at ang gastos mo ay 20.00. Ang final value fee ay 8.16 at ang bayad kada order ay 0.40, kaya ang matitira ay 31.44 na tubo.</p>
<x-calculator-example :tool="$tool" />

<h2>Mga tip para mas malaki ang maiuwi sa bawat benta</h2>
<ul>
    <li>Naniningil ang eBay ng fee sa shipping, kaya singilin ang talagang halaga ng postage.</li>
    <li>Alamin ang rate ng iyong category. May mga mas mababa o mas mataas kaysa 13.6%.</li>
    <li>Subukan ang iba't ibang ad rate para malaman kung magkano ang kaya mong ilaan sa promotion.</li>
</ul>
