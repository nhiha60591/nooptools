{{-- qr-code-generator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣẹ̀dá QR code láti inú ọ̀rọ̀ kankan</h2>
<p>QR code jẹ́ bárékódù onígun mẹ́rin tí kámẹ́rà fóònù lè kà. Bí o bá ṣe ṣàyẹ̀wò rẹ̀, yóò ṣí ojú òpó wẹ́ẹ̀bù, yóò so ọ́ mọ́ nẹ́tíwọ̀kì Wi-Fi, yóò fi ìkànsí pamọ́ tàbí yóò fi ìfiranṣẹ́ hàn. Tẹ tàbí lẹ̀ àkóónú rẹ, QR code náà yóò sì farahàn lójúkan, ó ṣetán láti gbà sílẹ̀.</p>
<p>Àwọn kóòdù wọ̀nyí jẹ́ aláìyípadà: àkóónú rẹ wà nínú àpẹẹrẹ fúnra rẹ̀. Wọn kì í parí, wọn kò ní ààlà ìṣàyẹ̀wò, wọn kì í sì í darí àwọn èèyàn la ìjápọ̀ ìtọpinpin kọjá. Gbogbo rẹ̀ ni a ṣẹ̀dá nínú ẹ̀rọ aṣàwárí rẹ, nítorí náà kò sí ohun tí o tẹ tí a fi ránṣẹ́ sí àwọn olupin wa.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Lẹ ìjápọ̀ kan tàbí tẹ ọ̀rọ̀ rẹ sí ẹ̀gbẹ́ òsì. Fún Wi-Fi, àwọn ìkànsí àti àwọn mìíràn, lo ọ̀kan lára àwọn ọ̀nà kíkọ tí a ṣe àkójọ rẹ̀ nísàlẹ̀.</li>
    <li>Yan <strong>SVG</strong> fún ìtẹ̀jáde àti àwọn irinṣẹ́ ìṣàpẹẹrẹ, tàbí <strong>PNG</strong> fún àwọn ìwé, ìbánisọ̀rọ̀ àti àwọn ojú òpó wẹ́ẹ̀bù.</li>
    <li>Ṣètò <strong>Ìwọ̀n (px)</strong> àti <strong>Ààlà</strong> yí kóòdù náà ká.</li>
    <li>Ṣe é lọ́ṣọ̀ọ́: yan àwọn ìrísí <strong>Àwọn ojú ìkọ̀</strong>, <strong>Àwọn igun</strong> àti <strong>Àwọn ojú igun</strong>, yan <strong>Àwọ̀</strong> àti <strong>Ẹ̀yìn</strong>, kí o sì fi <strong>Logo</strong> rẹ kún un bí o bá fẹ́.</li>
    <li>Tẹ <strong>Gbà sílẹ̀</strong> láti fi àwòrán pamọ́, tàbí <strong>Daakọ</strong> láti dà kóòdù SVG tàbí data URL PNG kọ.</li>
    <li>Ṣàyẹ̀wò kóòdù náà pẹ̀lú fóònù rẹ kí o tó tẹ̀ ẹ́ jáde tàbí pín in.</li>
</ol>

<h2>Ohun tí o lè fi sínú QR code</h2>
<p>Àwọn fóònù mọ àwọn ọ̀nà kíkọ wọ̀nyí, wọ́n sì ń pèsè iṣẹ́ tó bá a mu, bíi dídara pọ̀ mọ́ nẹ́tíwọ̀kì tàbí pípe nọ́mbà náà.</p>
<table>
    <thead>
        <tr><th>Irú</th><th>Ọ̀rọ̀ tí a ó tẹ̀</th></tr>
    </thead>
    <tbody>
        <tr><td>Ojú òpó wẹ́ẹ̀bù</td><td><code>https://example.com</code></td></tr>
        <tr><td>Nẹ́tíwọ̀kì Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Ímeèlì</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Ìpè fóònù</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Ìfiranṣẹ́ ọ̀rọ̀</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Ibùdó</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Káàdì ìkànsí</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Ọ̀rọ̀ lásán</td><td>Ọ̀rọ̀ kankan, ní èdè kankan</td></tr>
    </tbody>
</table>
<p>Fún Wi-Fi, lo <code>T:WPA</code> fún àwọn nẹ́tíwọ̀kì WPA àti WPA2, <code>T:WEP</code> fún àwọn àtijọ́, tàbí <code>T:nopass</code> fún nẹ́tíwọ̀kì ṣíṣí. Fi backslash sí iwájú <code>;</code>, <code>,</code>, <code>:</code> tàbí <code>\</code> kankan nínú orúkọ nẹ́tíwọ̀kì tàbí ọ̀rọ̀ìwọlé.</p>

<h2>Ṣe QR code rẹ lọ́ṣọ̀ọ́</h2>
<table>
    <thead>
        <tr><th>Àṣàyàn</th><th>Àwọn yíyàn</th></tr>
    </thead>
    <tbody>
        <tr><td>Àwọn ojú ìkọ̀</td><td>Onígun mẹ́rin, Yíyípo díẹ̀ (àwọn ojú ìkọ̀ aládùúgbò máa ń darapọ̀ di ìrísí dídán) tàbí Àwọn ojú ìkọ̀ (àwọn ojú ìkọ̀ yíyípo)</td></tr>
        <tr><td>Àwọn igun</td><td>Onígun mẹ́rin, Yíyípo díẹ̀ tàbí Àyíká fún àwọn onígun ńlá mẹ́ta tó wà ní àwọn igun</td></tr>
        <tr><td>Àwọn ojú igun</td><td>Onígun mẹ́rin, Yíyípo díẹ̀ tàbí Àyíká fún ojú ìkọ̀ tó wà nínú onígun igun kọ̀ọ̀kan</td></tr>
        <tr><td>Ẹ̀yìn aláìrí</td><td>Ó fi ẹ̀yìn sílẹ̀ ní òfo, kí o lè gbé kóòdù náà sí orí àwòrán rẹ</td></tr>
        <tr><td>Logo</td><td>Àwòrán láti ẹ̀rọ rẹ, tí a gbé sí àárín lórí ìrọ̀rí kékeré; <strong>Ìwọ̀n logo (%)</strong> ni ó ń ṣètò bí ó ṣe fẹ̀ tó</td></tr>
    </tbody>
</table>
<p>Nígbà tí o bá fi logo kún un, kóòdù náà máa ń lo ìtúnṣe àṣìṣe gíga nígbà gbogbo, kí a lè tún kà á bó tilẹ̀ jẹ́ pé logo bo apá kan rẹ̀. A ń ka logo rẹ nínú ẹ̀rọ aṣàwárí rẹ, a kì í sì í gbé e sórí olupin.</p>

<h2>Àwọn ìpele ìtúnṣe àṣìṣe</h2>
<p>QR code máa ń tọ́jú àfikún dátà ìgbàpadà, kí a lè tún kà á nígbà tí apá kan kóòdù náà bá bàjẹ́ tàbí tí a bò ó. Ìpele tó ga jù túbọ̀ le, ṣùgbọ́n ó ń mú kí kóòdù náà dí dídì jù.</p>
<table>
    <thead>
        <tr><th>Ìpele</th><th>Ó lè gbà padà</th><th>Ó dára jù fún</th></tr>
    </thead>
    <tbody>
        <tr><td>Kékeré</td><td>Nǹkan bí 7%</td><td>Ọ̀rọ̀ gígùn tí a fi hàn lórí ìgbékalẹ̀</td></tr>
        <tr><td>Àárín</td><td>Nǹkan bí 15%</td><td>Ọ̀pọ̀ ìlò</td></tr>
        <tr><td>Quartile</td><td>Nǹkan bí 25%</td><td>Àwọn kóòdù tí a tẹ̀ jáde tí ó lè gbó</td></tr>
        <tr><td>Gíga</td><td>Nǹkan bí 30%</td><td>Àwọn ìtẹ̀jáde kékeré, àwọn ojú ilẹ̀ tí kò dán, tàbí logo lórí rẹ̀</td></tr>
    </tbody>
</table>

<h2>Àwọn ìmọ̀ràn fún àwọn kóòdù tí ń ṣiṣẹ́ ní gbogbo ìgbà</h2>
<ul>
    <li>Jẹ́ kí ìyàtọ̀ àwọ̀ lágbára: kóòdù dúdú lórí ẹ̀yìn tí ó fẹ́. Àwọn kóòdù tí a yí àwọ̀ wọn padà tàbí tí wọ́n fúyẹ́ jù kì í ṣiṣẹ́ lórí ọ̀pọ̀ fóònù.</li>
    <li>Pẹ̀lú ẹ̀yìn aláìrí, gbé kóòdù náà sí ibi tí ó fẹ́, tí ó sì mọ́, kì í ṣe lórí fọ́tò tàbí àwọ̀ dúdú.</li>
    <li>Fi ààlà tí kò dín ní modulu mẹ́rin sílẹ̀ yí kóòdù náà ká. Àwọn ẹ̀rọ ìṣàyẹ̀wò nílò agbègbè ìdákẹ́jẹ́ yìí láti rí i.</li>
    <li>Tẹ̀ ẹ́ jáde tí kò dín ní 2 cm (0.8 in) ní fífẹ̀, kí ó sì tóbi jù bẹ́ẹ̀ lọ bí àwọn èèyàn yóò bá ṣàyẹ̀wò rẹ̀ láti ọ̀nà jínjìn.</li>
    <li>Àkóónú kúkúrú ń ṣe kóòdù tí ó rọrùn jù. Lo ìjápọ̀ kúkúrú dípò URL gígùn tó ní àwọn pàrámítà ìtọpinpin.</li>
    <li>Lo SVG nígbà tí o bá ń tẹ̀ ẹ́ jáde ní ìwọ̀n ńlá, kí àwọn etí rẹ̀ lè máa mú.</li>
</ul>
