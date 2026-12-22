{{-- loan-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Magkano talaga ang halaga ng isang loan</h2>
<p>Ilagay kung magkano ang uutangin mo, ang taunang interest rate at kung gaano katagal mo itong babayaran. Makikita mo ang buwanang bayad, ang kabuuang interes, ang kabuuang babayaran mo at kung kailan matatapos ang loan. Magdagdag ng karagdagang buwanang bayad para makita kung gaano ka kaagang matatapos at kung magkano ang matitipid mo sa interes.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Halaga ng loan</strong>.</li>
    <li>Ilagay ang <strong>Taunang interest rate</strong> mula sa alok sa iyong loan.</li>
    <li>Sa ilalim ng <strong>Settings</strong>, piliin kung taon o buwan ang tagal, pagkatapos ay ilagay ang <strong>Tagal ng loan</strong>.</li>
    <li>Kung gusto, maglagay ng <strong>Karagdagang buwanang bayad</strong>.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Ang formula</h2>
<table>
    <thead>
        <tr><th>Resulta</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Buwanang rate (r)</td><td>taunang rate ÷ 12</td></tr>
        <tr><td>Buwanang bayad</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Kabuuang binayaran</td><td>buwanang bayad × n</td></tr>
        <tr><td>Kabuuang interes</td><td>kabuuang binayaran − P</td></tr>
    </tbody>
</table>
<p>Ang P ay ang halaga ng loan at ang n ay ang bilang ng buwanang bayad. Kapag may karagdagang bayad, binabayaran ang loan buwan-buwan: ang interes ng bawat buwan ay kinukuwenta sa natitirang balanse, at ang natitira sa bayad ay ibinabawas sa balanse.</p>

<h2>Halimbawa</h2>
<p>Ang loan na 20,000.00 na may 6.5% kada taon sa loob ng 5 taon ay may buwanang bayad na 391.32. Sa 60 bayad, makakabayad ka ng 23,479.38, kung saan 3,479.38 ang interes.</p>
<x-calculator-example :tool="$tool" />

<h2>Mga paraan para mabawasan ang interes</h2>
<ul>
    <li><strong>Magbayad ng extra bawat buwan.</strong> Sa halimbawa sa itaas, ang dagdag na 100.00 kada buwan ay tatapos sa loan nang 13 buwan nang mas maaga at makakatipid ng 823.87 sa interes.</li>
    <li><strong>Pumili ng mas maikling tagal.</strong> Mas mataas ang buwanang bayad, pero mas kaunti ang panahon para lumaki ang interes.</li>
    <li><strong>Ihambing ang mga rate.</strong> Kahit kalahating porsyento lang ay malaki ang epekto sa malaki o matagal na loan.</li>
</ul>
<p>Tanungin ang iyong nagpapautang kung napupunta sa principal ang mga karagdagang bayad at kung walang bayad sa maagang pagbabayad.</p>
