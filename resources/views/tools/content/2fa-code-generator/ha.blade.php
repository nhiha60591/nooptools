{{-- 2fa-code-generator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Samun lambar 2FA daga maɓallin sirrinka</h2>
<p>Tabbatarwa ta mataki biyu (2FA) tana buƙatar lamba mai lambobi 6 da ke canzawa duk bayan daƙiƙa 30. Manhajojin tabbatarwa suna ƙirƙirar wannan lambar daga maɓallin sirri, haka ma wannan kayan aiki. Manna maɓallin sai lambar ta yanzu ta bayyana, tare da ƙirgen lokaci zuwa ta gaba.</p>
<p>Duk abin yana gudana a cikin burauzarka. Ba a taɓa aika sirrinka zuwa sabar mu ko adana shi ba.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>Kwafi maɓallin sirri na 2FA daga shafin da kake saitawa, ko daga kwafin ajiyarka.</li>
    <li>Manna shi a hagu. Kana iya manna hanyar haɗin <code>otpauth://</code> ko maɓallai da dama, ɗaya a kowane layi.</li>
    <li>Kwafi lambar kafin ƙirgen lokaci ya ƙare. Sabuwar lamba tana bayyana kai tsaye.</li>
    <li>Canja <strong>Lambobi</strong>, <strong>Tsawon lokaci (daƙiƙa)</strong> ko <strong>Algorithm</strong> kawai idan shafin yana buƙatar saitunan da ba na yau da kullum ba.</li>
</ol>

<h2>Abin da za ka iya mannawa</h2>
<table>
    <thead>
        <tr><th>Abin da ake shigarwa</th><th>Misali</th></tr>
    </thead>
    <tbody>
        <tr><td>Maɓallin sirri</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Maɓallin sirri mai tazara</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Hanyar haɗin otpauth:// daga lambar QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Saitunan da ke cikin hanyar haɗin <code>otpauth://</code>, kamar adadin lambobi ko tsawon lokaci, su ne ake fara bi kafin zaɓuɓɓukan.</p>

<h2>Yadda lambobin 2FA ke aiki</h2>
<p>Lambobin suna bin ƙa'idar TOTP (RFC 6238), wadda Google Authenticator, Microsoft Authenticator, Authy da yawancin shafuka ke amfani da ita.</p>
<ol>
    <li>Ana juya maɓallin sirri daga Base32 zuwa bytes da kai da shafin kuke rabawa.</li>
    <li>Ana raba lokacin yanzu zuwa matakai na daƙiƙa 30, don kowa ya samu lambar mataki iri ɗaya.</li>
    <li>Ana ɗaukar HMAC-SHA1 na lambar matakin, tare da sirrin a matsayin maɓalli, a taƙaita shi zuwa lamba mai lambobi 6.</li>
    <li>Shafin yana yin lissafi iri ɗaya. Idan lambobin sun yi daidai, ana shigar da kai.</li>
</ol>
<p>Saboda lokaci da sirri kawai ake buƙata, lambobin suna aiki ba tare da intanet ba. Amma dole agogon na'urarka ya zama daidai.</p>

<h2>Kare sirrinka</h2>
<ul>
    <li>Sirrin 2FA yana da muhimmanci kamar kalmar sirri. Duk wanda ya same shi zai iya ƙirƙirar lambobinka.</li>
    <li>Ajiye kwafin ajiya a cikin manajan kalmomin sirri ko rubutu mai ɓoyayye, ba a cikin imel ko hira ta fili ba.</li>
    <li>Manna sirri kawai a kayan aikin da ke gudana a cikin burauzarka, kamar wannan.</li>
</ul>
