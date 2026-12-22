{{-- savings-goal-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gawing buwanang plano ang iyong goal</h2>
<p>Maging pambayad man ito sa bahay, kotse o emergency fund, ilagay kung magkano ang kailangan mo, ang naipon mo na, ang interest rate at kung kailan mo kailangan ang pera. Makikita mo kung magkano ang dapat mong ipunin kada buwan para maabot ito.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Ilagay ang iyong <strong>Savings goal</strong> at ang iyong <strong>Kasalukuyang ipon</strong>.</li>
    <li>Ilagay ang <strong>Taunang interest rate</strong> ng iyong ipon. Gamitin ang 0% para sa cash.</li>
    <li>Ilagay ang <strong>Taon para maabot ang goal</strong>.</li>
    <li>Basahin ang buwanang deposito. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Ang formula</h2>
<table>
    <thead>
        <tr><th>Resulta</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Buwanang paglago (g)</td><td>1 + rate ÷ 12</td></tr>
        <tr><td>Kulang pa</td><td>goal − kasalukuyang ipon × g<sup>n</sup></td></tr>
        <tr><td>Buwanang deposito</td><td>kulang pa × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>Ang n ay ang bilang ng buwan. Kapag walang interes, ang buwanang deposito ay ang kulang pa ÷ n lang.</p>

<h2>Halimbawa</h2>
<p>Para maabot ang 50,000.00 sa loob ng 5 taon na may naipon nang 5,000.00 sa 4%, kailangan mong magdeposito ng 662.08 kada buwan. Maglalagay ka ng kabuuang 39,724.61, at ang interes ay madadagdag ng 5,275.39.</p>
<x-calculator-example :tool="$tool" />

<h2>Panatilihin ang ugali</h2>
<ul>
    <li><strong>I-automate ito.</strong> Mag-set up ng standing transfer tuwing sahod para naitabi na ang pera bago mo pa ito magastos.</li>
    <li><strong>Dagdagan ang oras.</strong> Ang isang dagdag na taon ay nagpapababa sa buwanang deposito at hinahayaan ang interes na gumawa ng mas malaking bahagi.</li>
    <li><strong>Suriin ulit.</strong> Kapag nagbago ang rate o ang ipon mo, ilagay ang mga bagong numero para manatiling nasa tamang landas ang plano.</li>
</ul>
