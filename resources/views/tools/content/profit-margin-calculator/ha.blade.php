{{-- profit-margin-calculator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup da farashi a wuri ɗaya</h2>
<p>Shigar da abin da kaya ya kashe ka da kuma farashin da kake sayar da shi domin ganin riba, margin da markup ɗinka. Ko kuma ka fara daga margin ko markup da kake niyya domin ka nemo farashin da ya dace.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>A ƙarƙashin <strong>Saituna</strong>, zaɓi <strong>Yanayi</strong>.</li>
    <li>Shigar da <strong>Farashin kaya</strong> na abin.</li>
    <li>Shigar da <strong>Farashin sayarwa</strong>, <strong>Margin da ake niyya</strong> ko <strong>Markup da ake niyya</strong>, bisa ga yanayin da ka zaɓa.</li>
    <li>Karanta sakamakon. Yana sabuntawa yayin da kake rubutu.</li>
</ol>

<h2>Dabarun lissafi</h2>
<table>
    <thead>
        <tr><th>Sakamako</th><th>Dabarar lissafi</th></tr>
    </thead>
    <tbody>
        <tr><td>Riba</td><td>farashi − farashin kaya</td></tr>
        <tr><td>Margin</td><td>(farashi − farashin kaya) ÷ farashi</td></tr>
        <tr><td>Markup</td><td>(farashi − farashin kaya) ÷ farashin kaya</td></tr>
        <tr><td>Farashi daga margin</td><td>farashin kaya ÷ (1 − margin)</td></tr>
        <tr><td>Farashi daga markup</td><td>farashin kaya × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Misali da lissafi</h2>
<p>Wani abu ya kashe 40.00 kuma ana sayar da shi 100.00. Ribar ita ce 60.00, wato margin na 60% da markup na 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin ko markup?</h2>
<p>Margin kullum yana ƙasa da markup a farashi ɗaya. Markup na 50% margin ne na 33.33% kawai, don haka ka tabbata ka san wanne ne manufar farashin da ake nufi.</p>
