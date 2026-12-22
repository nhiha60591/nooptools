{{-- compound-interest-calculator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kalli kuɗinka suna haɓaka</h2>
<p>Shigar da adadin farawa, nawa kake ƙarawa kowane wata, kuɗin ruwa da kuma shekarun da za ka yi ajiya. Za ka ga kuɗin ƙarshe, nawa daga ciki ruwa ne da kuma ribar shekara mai tasiri bisa tsarin haɓakar da ka zaɓa.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>Shigar da <strong>Adadin farawa</strong> da <strong>Gudummawar wata-wata</strong>.</li>
    <li>Shigar da <strong>Kuɗin ruwa na shekara</strong> da adadin <strong>Shekaru</strong>.</li>
    <li>A ƙarƙashin <strong>Saituna</strong>, zaɓi sau nawa ake haɓaka ruwa.</li>
    <li>Karanta sakamakon. Yana sabuntawa yayin da kake rubutu.</li>
</ol>

<h2>Dabarar lissafi</h2>
<table>
    <thead>
        <tr><th>Sakamako</th><th>Dabara</th></tr>
    </thead>
    <tbody>
        <tr><td>Haɓakar wata-wata (g)</td><td>(1 + rate ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Kuɗin ƙarshe</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Ribar shekara mai tasiri</td><td>(1 + rate ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Ruwan da aka samu</td><td>kuɗin ƙarshe − P − C × n</td></tr>
    </tbody>
</table>
<p>P shi ne adadin farawa, C gudummawar wata-wata, n adadin watanni, k kuma adadin sau da ake haɓaka ruwa a shekara (1, 4, 12 ko 365).</p>

<h2>Misali</h2>
<p>Idan ka fara da 10,000.00 kuma ka ƙara 200.00 a wata da ruwa 7% da ke haɓaka kowane wata, za ka sami 54,713.58 bayan shekaru 10. Ka zuba 34,000.00, don haka 20,713.58 ruwa ne.</p>
<x-calculator-example :tool="$tool" />

<h2>Lokaci ne ke yin babban aiki</h2>
<p>Ruwa yana samun ruwa, don haka haɓaka na ƙara sauri duk lokacin da ka daɗe. Da lambobin da ke sama, shekaru 20 maimakon 10 na ninka sakamakon fiye da sau biyu, ko da yake kana ƙara 24,000.00 kawai. Fara da wuri ya fi muhimmanci fiye da yawan sau da ake haɓaka ruwa.</p>
