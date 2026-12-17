{{-- url-encoder page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣe encode àti decode URL</h2>
<p>URL lè ní àwọn ohun kikọ kan pàtó nìkan. Àyè, àwọn lẹ́tà pẹ̀lú àmì (accent) àti àwọn àmì bíi <code>&amp;</code> tàbí <code>=</code> gbọ́dọ̀ jẹ́ percent-encoded, fún àpẹẹrẹ àyè di <code>%20</code>. Lo irinṣẹ́ yìí láti ṣe encode àwọn iye fún query string, tàbí láti decode URL tí a ti encode kí o lè kà á.</p>

<h2>Kí ni o lè ṣe pẹ̀lú irinṣẹ́ yìí?</h2>
<ul>
    <li>Ṣe encode iye kan (URL component) tàbí URL kíkún.</li>
    <li>Ṣe decode ọ̀rọ̀ tí a ti percent-encode, pẹ̀lú <code>+</code> tí a lò fún àyè nínú data fọ́ọ̀mù.</li>
    <li>Ṣe encode tàbí decode àtòjọ: ìlà kọ̀ọ̀kan ni a ń ṣe lọ́tọ̀ọ̀tọ̀.</li>
    <li>Tẹ Swap láti yí ohun tí o ṣẹ̀ṣẹ̀ ṣe padà.</li>
</ul>

<h2>Bí a ṣe ń ṣe encode tàbí decode URL</h2>
<ol>
    <li>Lẹ ọ̀rọ̀ tàbí URL rẹ sí Input pane.</li>
    <li>Yan Encode tàbí Decode, àti URL component tàbí Full URL.</li>
    <li>Daakọ èsì náà.</li>
</ol>

<h2>URL component àbí URL kíkún?</h2>
<p>Yan <strong>URL component</strong> fún iye tí o fẹ́ fi sínú URL, bí ọ̀rọ̀ wíwá: ó máa ń encode gbogbo ohun kikọ pàtàkì, pẹ̀lú <code>/</code>, <code>?</code> àti <code>&amp;</code>. Yan <strong>Full URL</strong> fún àdírẹ́sì kíkún: ó máa ń pa àwọn ohun kikọ tí ó fún URL ní ìṣètò rẹ̀ mọ́, kí ọ̀nà àsopọ̀ náà lè máa ṣiṣẹ́.</p>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />
