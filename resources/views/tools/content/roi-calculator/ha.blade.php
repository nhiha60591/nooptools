{{-- roi-calculator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Shin ya dace da kuɗin da aka kashe?</h2>
<p>Ribar jari (ROI) tana nuna yawan abin da jari ya samu idan aka kwatanta da abin da ya kashe. Shigar da abin da ka zuba da abin da ka samu a dawo da shi domin ganin riba, ROI da ninkin kuɗi. Ƙara tsawon lokacin da ka riƙe jarin domin ganin ROI na shekara-shekara, ta yadda za ka iya kwatanta jari masu tsawon lokaci daban-daban.</p>

<h2>Yadda ake amfani da ita</h2>
<ol>
    <li>Shigar da <strong>Adadin kuɗin da aka zuba</strong>, har da kuɗaɗen hidima.</li>
    <li>Shigar da <strong>Adadin kuɗin da aka dawo da shi</strong>: farashin sayarwa ko darajar yanzu, tare da duk wata riba da jarin ya biya.</li>
    <li>Idan kana so, shigar da <strong>Shekarun da aka riƙe</strong>.</li>
    <li>Karanta sakamakon. Yana sabuntawa yayin da kake rubutu.</li>
</ol>

<h2>Dabarun lissafi</h2>
<table>
    <thead>
        <tr><th>Sakamako</th><th>Dabarar lissafi</th></tr>
    </thead>
    <tbody>
        <tr><td>Riba</td><td>abin da aka dawo da shi − abin da aka zuba</td></tr>
        <tr><td>ROI</td><td>(abin da aka dawo da shi − abin da aka zuba) ÷ abin da aka zuba</td></tr>
        <tr><td>ROI na shekara-shekara</td><td>(abin da aka dawo da shi ÷ abin da aka zuba)<sup>1 ÷ shekaru</sup> − 1</td></tr>
        <tr><td>Ninkin kuɗi</td><td>abin da aka dawo da shi ÷ abin da aka zuba</td></tr>
    </tbody>
</table>

<h2>Misali</h2>
<p>Ka zuba 10,000.00 kuma ka samu 15,000.00 bayan shekara 3. Ribar ita ce 5,000.00, wato ROI na 50%, wanda yake daidai da 14.47% a shekara idan aka lissafa shi na shekara-shekara.</p>
<x-calculator-example :tool="$tool" />

<h2>Dalilin da ya sa ROI na shekara-shekara yake da muhimmanci</h2>
<p>Riba ta 50% tana jin kamar ta fi 30%, amma ba haka ba ne idan ta ɗauki shekara goma maimakon biyu. ROI na shekara-shekara yana sanya su a ma'aunin shekara ɗaya: 50% cikin shekara 10 kusan 4.1% ne a shekara, yayin da 30% cikin shekara 2 kusan 14% ne a shekara.</p>
