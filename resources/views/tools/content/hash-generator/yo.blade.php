{{-- hash-generator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣẹ̀dá hash MD5, SHA-1, SHA-256 àti SHA-512</h2>
<p>Iṣẹ́ hash máa ń yí ọ̀rọ̀ èyíkéyìí padà sí àmì ìdánimọ̀ tí gígùn rẹ̀ kò yí padà. Ìgbéwọlé kan náà máa ń fún hash kan náà nígbà gbogbo, àti pàápàá ìyípadà lẹ́tà kan ṣoṣo máa ń fún hash tí ó yàtọ̀ pátápátá. Lo hash láti fi wé àwọn fáìlì àti ọ̀rọ̀, láti ṣàyẹ̀wò àwọn ìgbàsílẹ̀ tàbí láti ṣẹ̀dá àwọn kọ́kọ́rọ́ cache.</p>

<h2>Kí ni o lè ṣe pẹ̀lú ẹ̀rọ ìṣẹ̀dá hash yìí?</h2>
<ul>
    <li>Gba MD5, SHA-1, SHA-256, SHA-384 àti SHA-512 ti ọ̀rọ̀ rẹ ní ìgbà kan náà.</li>
    <li>Ṣe hash ti èdè èyíkéyìí àti emoji: a kọ́kọ́ yí ọ̀rọ̀ padà sí UTF-8, bí ọ̀pọ̀ èdè ìṣàkóso ṣe máa ń ṣe.</li>
    <li>Fi àwọn hash hàn ní hexadecimal lẹ́tà kékeré tàbí lẹ́tà ńlá.</li>
</ul>

<h2>Bí a ṣe ń ṣẹ̀dá hash</h2>
<ol>
    <li>Fi ọ̀rọ̀ rẹ sínú àwọn Ìgbéwọlé (Input), tàbí tẹ Ṣí fáìlì.</li>
    <li>Daakọ hash tí o nílò láti inú àwọn Àbájáde (Output).</li>
</ol>

<h2>Hash wo ni kí n lò?</h2>
<p>Lo SHA-256 tàbí èyí tí ó lágbára jù fún ohunkóhun tí ó jẹ mọ́ ààbò. MD5 àti SHA-1 ti bàjẹ́ fún ète ààbò, ṣùgbọ́n wọ́n ṣì dára fún àyẹ̀wò kíákíá. Láti tọ́jú ọ̀rọ̀ ìgbaniwọlé, má ṣe lo ọ̀kan nínú àwọn hash wọ̀nyí nìkan: lo hash ọ̀rọ̀ ìgbaniwọlé tí ó lọ́ra bí bcrypt tàbí Argon2.</p>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />
