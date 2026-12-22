{{-- compound-interest-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tazama pesa yako ikikua</h2>
<p>Weka kiasi cha kuanzia, kiasi unachoongeza kila mwezi, kiwango cha riba na idadi ya miaka utakayoweka akiba. Utaona salio la mwisho, sehemu yake ambayo ni riba na kiwango cha mwaka kinachofaa kulingana na ukokotoaji wa riba shindanishi uliouchagua.</p>

<h2>Jinsi ya kutumia</h2>
<ol>
    <li>Weka <strong>Kiasi cha kuanzia</strong> na <strong>Mchango wa kila mwezi</strong>.</li>
    <li>Weka <strong>Kiwango cha riba kwa mwaka</strong> na idadi ya <strong>Miaka</strong>.</li>
    <li>Chini ya <strong>Mipangilio</strong>, chagua riba inakokotolewa mara ngapi.</li>
    <li>Soma matokeo. Husasishwa unapoandika.</li>
</ol>

<h2>Fomula</h2>
<table>
    <thead>
        <tr><th>Matokeo</th><th>Fomula</th></tr>
    </thead>
    <tbody>
        <tr><td>Ukuaji wa kila mwezi (g)</td><td>(1 + kiwango ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Salio la mwisho</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Kiwango cha mwaka kinachofaa</td><td>(1 + kiwango ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Riba iliyopatikana</td><td>salio la mwisho − P − C × n</td></tr>
    </tbody>
</table>
<p>P ni kiasi cha kuanzia, C ni mchango wa kila mwezi, n ni idadi ya miezi na k ni mara ambazo riba hukokotolewa kwa mwaka (1, 4, 12 au 365).</p>

<h2>Mfano uliokokotolewa</h2>
<p>Ukianza na 10,000.00 na kuongeza 200.00 kila mwezi kwa riba ya 7% inayokokotolewa kila mwezi, utakuwa na 54,713.58 baada ya miaka 10. Umeweka 34,000.00, kwa hiyo 20,713.58 ni riba.</p>
<x-calculator-example :tool="$tool" />

<h2>Muda hufanya kazi kubwa</h2>
<p>Riba huzaa riba, hivyo ukuaji huongezeka kasi kadiri unavyosubiri. Kwa namba za hapo juu, miaka 20 badala ya 10 huzidisha matokeo zaidi ya mara mbili, ingawa unaongeza 24,000.00 tu zaidi. Kuanza mapema ni muhimu zaidi kuliko mara ambazo riba hukokotolewa.</p>
