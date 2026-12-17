{{-- base64 page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣe ìkọ̀wé àti ìyípadà Base64</h2>
<p>Base64 ń kọ èyíkéyìí data pẹ̀lú àwọn lẹ́tà, nọ́mbà, <code>+</code> àti <code>/</code> nìkan, nítorí náà ó lè rìn lọ láìséwu nípasẹ̀ íméèlì, JSON, URL àti HTTP headers. Lo irinṣẹ́ yìí láti yí ọ̀rọ̀ padà sí Base64 tàbí yí okùn Base64 padà sí ọ̀rọ̀.</p>

<h2>Kí ni o lè ṣe pẹ̀lú irinṣẹ́ yìí?</h2>
<ul>
    <li>Yí ọ̀rọ̀ padà sí Base64 àti Base64 padà sí ọ̀rọ̀, pẹ̀lú àtìlẹ́yìn kíkún fún UTF-8 fún àmì ohùn, emoji àti àwọn ède tí kì í ṣe Látìnì.</li>
    <li>Lo ẹ̀yà tí ó bá URL mu, tí ó ń kọ <code>-</code> àti <code>_</code> dípò <code>+</code> àti <code>/</code>, fún URL àti JWT.</li>
    <li>Tẹ Swap láti yí ohun tí o kọ́kọ́ yí padà sí ọ̀nà mìíràn, tàbí ní ọ̀nà kejì.</li>
</ul>

<h2>Bí a ṣe lè yí Base64 padà tàbí yí i padà sí ọ̀rọ̀</h2>
<ol>
    <li>Lẹ ọ̀rọ̀ rẹ tàbí okùn Base64 sínú àgbègbè Input.</li>
    <li>Yan Encode tàbí Decode, kí o sì tan URL-safe bí o bá nílò rẹ̀.</li>
    <li>Daakọ èsì náà.</li>
</ol>

<h2>Base64 kì í ṣe ìpamọ́ data</h2>
<p>Ẹnikẹ́ni lè yí Base64 padà, nítorí náà má ṣe lò ó láti fi ọ̀rọ̀ aṣínà tàbí àṣírí pamọ́ rí. Ó tún mú data pọ̀ sí i tó bí ìdámẹ́ta: gbogbo baìtì 3 di ààmì 4.</p>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />
