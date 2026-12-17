{{-- encrypt-decrypt page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fi ọ̀rọ̀ pamọ́ àti ṣí i payá pẹ̀lú ọ̀rọ̀ aṣínà</h2>
<p>Ṣé o nílò láti fi àkọsílẹ̀, kọ́kọ́rọ̀ tàbí ìfiránṣẹ́ àṣírí ránṣẹ́ lórí ìkànnì tí o kò gbẹ́kẹ̀lé? Fi ọ̀rọ̀ náà pamọ́ níbí pẹ̀lú ọ̀rọ̀ aṣínà, fi èsì náà ránṣẹ́, kí o sì pín ọ̀rọ̀ aṣínà náà ní ọ̀nà mìíràn. Ẹni náà yóò ṣí i payá lórí ojú-ìwé yìí.</p>

<h2>Báwo ló ṣe ń ṣiṣẹ́?</h2>
<ul>
    <li>A fi AES-256-GCM pa ọ̀rọ̀ mọ́, ìlànà ìgbàlódé tí ó tún máa ń mọ̀ bí a bá ti fọwọ́ kan an.</li>
    <li>A fi PBKDF2-SHA-256 àti ìyípo 250,000 ṣe kọ́kọ́rọ̀ láti ọ̀rọ̀ aṣínà rẹ.</li>
    <li>A máa ń fi salt àti IV alápamọ́ kún un ní gbogbo ìgbà, nítorí náà ọ̀rọ̀ kan náà máa ń fún ní èsì yàtọ̀.</li>
    <li>Gbogbo rẹ̀ ń ṣiṣẹ́ nínú aṣàwákiri rẹ: ọ̀rọ̀ náà àti ọ̀rọ̀ aṣínà náà kò lọ síbìkankan.</li>
</ul>

<h2>Bí a ṣe ń fi ọ̀rọ̀ pamọ́</h2>
<ol>
    <li>Yan Encrypt kí o sì tẹ ọ̀rọ̀ aṣínà tí ó lágbára.</li>
    <li>Lẹ ọ̀rọ̀ rẹ sínú Input.</li>
    <li>Daakọ ọ̀rọ̀ tí a ti pamọ́. Láti kà á, yan Decrypt, tẹ ọ̀rọ̀ aṣínà kan náà kí o sì lẹ ó sínú.</li>
</ol>
