{{-- loan-calculator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Abin da rance ke kashewa a zahiri</h2>
<p>Shigar da adadin kuɗin da kake karɓa, ribar shekara da tsawon lokacin da za ka biya shi. Za ka ga biyan wata-wata, jimillar riba, jimillar da za ka biya da kuma lokacin da rancen zai ƙare. Ƙara ƙarin biyan kuɗi na wata-wata don ganin yadda za ka gama da wuri da kuma yawan ribar da za ka tsira da ita.</p>

<h2>Yadda ake amfani da ita</h2>
<ol>
    <li>Shigar da <strong>Adadin rance</strong>.</li>
    <li>Shigar da <strong>Ribar shekara</strong> daga tayin rancenka.</li>
    <li>A ƙarƙashin <strong>Saituna</strong>, zaɓi ko wa'adin yana cikin shekaru ko watanni, sannan ka shigar da <strong>Wa'adin rance</strong>.</li>
    <li>Idan kana so, shigar da <strong>Ƙarin biyan kuɗi na wata-wata</strong>.</li>
    <li>Karanta sakamakon. Yana sabuntawa yayin da kake rubutu.</li>
</ol>

<h2>Dabarar lissafi</h2>
<table>
    <thead>
        <tr><th>Sakamako</th><th>Dabara</th></tr>
    </thead>
    <tbody>
        <tr><td>Ribar wata (r)</td><td>ribar shekara ÷ 12</td></tr>
        <tr><td>Biyan wata-wata</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Jimillar da aka biya</td><td>biyan wata-wata × n</td></tr>
        <tr><td>Jimillar riba</td><td>jimillar da aka biya − P</td></tr>
    </tbody>
</table>
<p>P shi ne adadin rance, n kuma shi ne yawan biyan wata-wata. Idan akwai ƙarin biyan kuɗi, ana biyan rancen wata bayan wata: ana lissafa ribar kowane wata a kan ragowar kuɗin da ba a biya ba, sauran biyan kuma na rage ragowar kuɗin.</p>

<h2>Misali</h2>
<p>Rancen 20,000.00 da riba 6.5% a shekara har tsawon shekaru 5 yana da biyan wata-wata na 391.32. A cikin biyan kuɗi 60 za ka biya 23,479.38, wanda 3,479.38 daga ciki riba ce.</p>
<x-calculator-example :tool="$tool" />

<h2>Hanyoyin biyan ƙarancin riba</h2>
<ul>
    <li><strong>Ƙara biyan kuɗi kowane wata.</strong> A misalin da ke sama, ƙarin 100.00 a wata yana kawo ƙarshen rancen watanni 13 da wuri kuma yana tseratar da 823.87 na riba.</li>
    <li><strong>Zaɓi wa'adi mafi gajarta.</strong> Biyan wata-wata zai fi yawa, amma riba tana da ƙarancin lokacin taruwa.</li>
    <li><strong>Kwatanta ribobi.</strong> Ko rabin kashi ɗaya yana kawo bambanci a babban rance ko mai tsawon lokaci.</li>
</ul>
<p>Ka tabbatar da mai ba ka rance cewa ƙarin biyan kuɗi na shiga cikin ainihin rancen kuma babu kuɗin biyan rance kafin lokaci.</p>
