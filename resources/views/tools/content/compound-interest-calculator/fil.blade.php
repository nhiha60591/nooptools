{{-- compound-interest-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Panoorin ang paglago ng iyong pera</h2>
<p>Ilagay ang panimulang halaga, kung magkano ang idinaragdag mo kada buwan, ang interest rate at kung ilang taon kang mag-iipon. Makikita mo ang pinal na balanse, kung magkano rito ang interes at ang epektibong taunang rate para sa compounding na pipiliin mo.</p>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Panimulang halaga</strong> at ang <strong>Buwanang kontribusyon</strong>.</li>
    <li>Ilagay ang <strong>Taunang interest rate</strong> at ang bilang ng <strong>Taon</strong>.</li>
    <li>Sa ilalim ng <strong>Mga setting</strong>, piliin kung gaano kadalas kino-compound ang interest.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Ang formula</h2>
<table>
    <thead>
        <tr><th>Resulta</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Buwanang paglago (g)</td><td>(1 + rate ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Pinal na balanse</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Epektibong taunang rate</td><td>(1 + rate ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Kinitang interest</td><td>pinal na balanse − P − C × n</td></tr>
    </tbody>
</table>
<p>Ang P ay ang panimulang halaga, C ang buwanang kontribusyon, n ang bilang ng buwan at k ang bilang ng beses na kino-compound ang interest sa isang taon (1, 4, 12 o 365).</p>

<h2>Halimbawa</h2>
<p>Kung magsisimula ka sa 10,000.00 at magdaragdag ng 200.00 kada buwan sa 7% na kino-compound buwan-buwan, magkakaroon ka ng 54,713.58 pagkalipas ng 10 taon. Nag-ambag ka ng 34,000.00, kaya 20,713.58 ang interest.</p>
<x-calculator-example :tool="$tool" />

<h2>Oras ang gumagawa ng malaking bahagi</h2>
<p>Kumikita rin ng interest ang interest, kaya bumibilis ang paglago habang tumatagal. Sa mga numero sa itaas, kapag 20 taon sa halip na 10, mahigit doble ang resulta, kahit 24,000.00 lang ang idinagdag mo. Mas mahalaga ang maagang pagsisimula kaysa sa dalas ng compounding.</p>
