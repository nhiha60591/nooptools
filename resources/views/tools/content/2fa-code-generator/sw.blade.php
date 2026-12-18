{{-- 2fa-code-generator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Pata msimbo wa 2FA kutoka kwa ufunguo wako wa siri</h2>
<p>Uthibitishaji wa hatua mbili (2FA) huomba msimbo wa tarakimu 6 unaobadilika kila sekunde 30. Programu za uthibitishaji hutengeneza msimbo huo kutoka kwa ufunguo wa siri, na zana hii hufanya vivyo hivyo. Bandika ufunguo na msimbo wa sasa utaonekana, pamoja na kipima muda cha kuhesabu hadi msimbo unaofuata.</p>
<p>Kila kitu hufanyika kwenye kivinjari chako. Siri yako haitumwi kwenye seva zetu wala kuhifadhiwa.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Nakili ufunguo wa siri wa 2FA kutoka kwenye tovuti unayoisanidi, au kutoka kwenye nakala yako ya akiba.</li>
    <li>Ubandike upande wa kushoto. Unaweza pia kubandika kiungo cha <code>otpauth://</code>, au funguo kadhaa, kimoja kwa kila mstari.</li>
    <li>Nakili msimbo kabla muda haujaisha. Msimbo mpya huonekana kiotomatiki.</li>
    <li>Badilisha <strong>Tarakimu</strong>, <strong>Muda (sekunde)</strong> au <strong>Algoriti</strong> tu ikiwa tovuti inataka mipangilio isiyo ya kawaida.</li>
</ol>

<h2>Unachoweza kubandika</h2>
<table>
    <thead>
        <tr><th>Ingizo</th><th>Mfano</th></tr>
    </thead>
    <tbody>
        <tr><td>Ufunguo wa siri</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Ufunguo wa siri wenye nafasi</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Kiungo cha otpauth:// kutoka kwenye msimbo wa QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Mipangilio iliyo ndani ya kiungo cha <code>otpauth://</code>, kama tarakimu au muda, ina kipaumbele juu ya chaguo zilizopo.</p>

<h2>Jinsi misimbo ya 2FA inavyofanya kazi</h2>
<p>Misimbo hufuata kiwango cha TOTP (RFC 6238), kinachotumiwa na Google Authenticator, Microsoft Authenticator, Authy na tovuti nyingi.</p>
<ol>
    <li>Ufunguo wa siri husimbuliwa kutoka Base32 kuwa baiti ambazo wewe na tovuti mnazishiriki.</li>
    <li>Muda wa sasa hugawanywa katika hatua za sekunde 30, hivyo kila mtu hupata nambari ileile ya hatua.</li>
    <li>HMAC-SHA1 ya nambari ya hatua, ikitumia siri kama ufunguo, hupunguzwa hadi nambari ya tarakimu 6.</li>
    <li>Tovuti hufanya hesabu ileile. Nambari zikilingana, unaingia.</li>
</ol>
<p>Kwa kuwa muda na siri pekee ndivyo vinavyohitajika, misimbo hufanya kazi bila intaneti. Hata hivyo, saa ya kifaa chako lazima iwe sahihi.</p>

<h2>Linda siri yako</h2>
<ul>
    <li>Siri ya 2FA ni nyeti kama nenosiri. Yeyote anayeimiliki anaweza kutengeneza misimbo yako.</li>
    <li>Hifadhi nakala za akiba kwenye kidhibiti cha manenosiri au dokezo lililosimbwa, kamwe si kwenye barua pepe au gumzo la kawaida.</li>
    <li>Bandika siri kwenye zana zinazofanya kazi kwenye kivinjari chako pekee, kama hii.</li>
</ul>
