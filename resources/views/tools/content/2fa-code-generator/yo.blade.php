{{-- 2fa-code-generator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gba kóòdù 2FA láti inú kọ́kọ́rọ́ àṣírí rẹ</h2>
<p>Ìfẹ̀rí-ìdánimọ̀-ìbẹ̀rẹ̀-méjì (2FA) máa ń béèrè kóòdù oní-díjítì mẹ́fà tó ń yí padà ní ìṣẹ́jú-àyá 30 kọ̀ọ̀kan. Àwọn ohun èlò ìfẹ̀rí-ìdánimọ̀ (authenticator) máa ń ṣe kóòdù yẹn láti inú kọ́kọ́rọ́ àṣírí, irinṣẹ́ yìí náà sì ń ṣe bẹ́ẹ̀. Lẹ kọ́kọ́rọ́ náà, kóòdù tó wà lọ́wọ́lọ́wọ́ yóò sì hàn, pẹ̀lú ìkà-sẹ́yìn sí èyí tó kàn.</p>
<p>Gbogbo nǹkan ń ṣiṣẹ́ nínú aṣàwákiri rẹ. A kì í fi àṣírí rẹ ránṣẹ́ sí àwọn olupin wa, a kì í sì í fi pamọ́.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Ṣe ẹ̀dà kọ́kọ́rọ́ àṣírí 2FA láti orí ojú òpó tí ò ń ṣètò, tàbí láti inú àpamọ́ ìṣàfẹ̀yìntì rẹ.</li>
    <li>Lẹ̀ ẹ́ sí apá òsì. O tún lè lẹ ọ̀nà asopọ̀ <code>otpauth://</code>, tàbí kọ́kọ́rọ́ púpọ̀, ọ̀kan ní ìlà kọ̀ọ̀kan.</li>
    <li>Ṣe ẹ̀dà kóòdù náà kí ìkà-sẹ́yìn tó parí. Kóòdù tuntun yóò hàn fúnra rẹ̀.</li>
    <li>Yí <strong>Àwọn díjítì</strong>, <strong>Àkókò (ìṣẹ́jú-àyá)</strong> tàbí <strong>Algorithm</strong> padà nìkan bí ojú òpó náà bá béèrè àwọn ètò tí kì í ṣe déédé.</li>
</ol>

<h2>Ohun tí o lè lẹ̀</h2>
<table>
    <thead>
        <tr><th>Ohun tí a fi sínú</th><th>Àpẹẹrẹ</th></tr>
    </thead>
    <tbody>
        <tr><td>Kọ́kọ́rọ́ àṣírí</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Kọ́kọ́rọ́ àṣírí tó ní àlàfo</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Ọ̀nà asopọ̀ otpauth:// láti inú kóòdù QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Àwọn ètò inú ọ̀nà asopọ̀ <code>otpauth://</code>, bí àwọn díjítì tàbí àkókò, ní ìkáyèsí ju àwọn àṣàyàn lọ.</p>

<h2>Bí àwọn kóòdù 2FA ṣe ń ṣiṣẹ́</h2>
<p>Àwọn kóòdù náà tẹ̀lé ìlànà TOTP (RFC 6238), tí Google Authenticator, Microsoft Authenticator, Authy àti ọ̀pọ̀ jù lọ àwọn ojú òpó ń lò.</p>
<ol>
    <li>A máa ń yí kọ́kọ́rọ́ àṣírí padà láti Base32 sí bytes tí ìwọ àti ojú òpó náà jọ ń pín.</li>
    <li>A pín àkókò lọ́wọ́lọ́wọ́ sí ìpele ìṣẹ́jú-àyá 30, kí gbogbo ènìyàn lè gba nọ́mbà ìpele kan náà.</li>
    <li>A gba HMAC-SHA1 ti nọ́mbà ìpele náà, pẹ̀lú àṣírí gẹ́gẹ́ bí kọ́kọ́rọ́, a sì gé e kù sí nọ́mbà oní-díjítì mẹ́fà.</li>
    <li>Ojú òpó náà máa ń ṣe ìṣírò kan náà. Tí nọ́mbà méjèèjì bá jọra, a máa wọlé fún ọ.</li>
</ol>
<p>Nítorí pé àkókò àti àṣírí nìkan ni a nílò, àwọn kóòdù ń ṣiṣẹ́ láìsí íńtánẹ́ẹ̀tì. Ṣùgbọ́n aago ẹ̀rọ rẹ gbọ́dọ̀ péye.</p>

<h2>Dáàbò bo àṣírí rẹ</h2>
<ul>
    <li>Àṣírí 2FA ṣe pàtàkì bí ọ̀rọ̀ aṣínà. Ẹnikẹ́ni tó bá ní i lè ṣe àwọn kóòdù rẹ.</li>
    <li>Fi àwọn ìṣàfẹ̀yìntì pamọ́ sínú olùṣàkóso ọ̀rọ̀ aṣínà tàbí àkọsílẹ̀ tí a fi ìsokọ̀rọ̀ pamọ́, má ṣe fi wọ́n sínú ímeèlì tàbí ìwíjọ lásán.</li>
    <li>Lẹ àwọn àṣírí sínú àwọn irinṣẹ́ tó ń ṣiṣẹ́ nínú aṣàwákiri rẹ nìkan, bíi èyí.</li>
</ul>
