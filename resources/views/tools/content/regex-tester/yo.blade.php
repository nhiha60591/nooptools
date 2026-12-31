{{-- regex-tester page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Dán àpẹẹrẹ wò kí o tó lò ó</h2>
<p>Tẹ regular expression àti ọ̀rọ̀ kan láti rí ohun tí ó bá a mu lẹ́sẹ̀kẹsẹ̀. A máa fi àmì hàn lórí gbogbo ohun tí ó bá a mu, a sì máa ṣe àkójọ rẹ̀ pẹ̀lú ipò rẹ̀ àti àwọn ẹgbẹ́.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Tẹ àpẹẹrẹ náà láìsí àmì slash, kí o sì tan àwọn flag tí o nílò.</li>
    <li>Lẹ ọ̀rọ̀ tí o fẹ́ wá nínú rẹ̀.</li>
    <li>Tí o bá fẹ́, kọ nǹkan sí <strong>Rọ́pò pẹ̀lú</strong> láti wo ọ̀rọ̀ náà lẹ́yìn ìrọ́pò.</li>
</ol>

<h2>Àkópọ̀ ìtọ́kasí kíákíá</h2>
<table>
    <thead>
        <tr><th>Àpẹẹrẹ</th><th>Ohun tí ó bá mu</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Nọ́ńbà kan</td></tr>
        <tr><td><code>\w</code></td><td>Lẹ́tà láti a dé z, nọ́ńbà kan tàbí àmì underscore</td></tr>
        <tr><td><code>\s</code></td><td>Àlàfo, tab tàbí ìlà tuntun</td></tr>
        <tr><td><code>.</code></td><td>Àmì èyíkéyìí àfi ìlà tuntun</td></tr>
        <tr><td><code>a*</code></td><td>Ní ìgbà òdo tàbí jù bẹ́ẹ̀ lọ</td></tr>
        <tr><td><code>a+</code></td><td>Ní ìgbà kan tàbí jù bẹ́ẹ̀ lọ</td></tr>
        <tr><td><code>a?</code></td><td>Ní ìgbà òdo tàbí ìgbà kan</td></tr>
        <tr><td><code>[abc]</code></td><td>Ọ̀kan nínú àwọn àmì wọ̀nyí</td></tr>
        <tr><td><code>(abc)</code></td><td>Ẹgbẹ́ kan tí o lè tún lò gẹ́gẹ́ bí <code>$1</code></td></tr>
        <tr><td><code>^</code> àti <code>$</code></td><td>Ìbẹ̀rẹ̀ àti òpin ọ̀rọ̀ náà, tàbí ti ìlà kọ̀ọ̀kan pẹ̀lú flag m</td></tr>
    </tbody>
</table>
