{{-- 2fa-code-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kumuha ng 2FA code mula sa iyong secret key</h2>
<p>Humihingi ang two-factor authentication (2FA) ng 6-digit na code na nagbabago kada 30 segundo. Ginagawa ng mga authenticator app ang code na iyon mula sa isang secret key, at ganoon din ang ginagawa ng tool na ito. I-paste ang key at lalabas ang kasalukuyang code, kasama ang countdown para sa susunod.</p>
<p>Lahat ay tumatakbo sa iyong browser. Hindi kailanman ipinapadala sa aming mga server o sine-save ang iyong secret.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Kopyahin ang 2FA secret key mula sa site na sine-set up mo, o mula sa iyong backup.</li>
    <li>I-paste ito sa kaliwa. Maaari ka ring mag-paste ng <code>otpauth://</code> link, o ng ilang key, isa kada linya.</li>
    <li>Kopyahin ang code bago maubos ang countdown. Kusang lalabas ang bagong code.</li>
    <li>Baguhin lang ang <strong>Digits</strong>, <strong>Period (seconds)</strong> o <strong>Algorithm</strong> kung humihingi ang site ng hindi karaniwang setting.</li>
</ol>

<h2>Ano ang maaari mong i-paste</h2>
<table>
    <thead>
        <tr><th>Input</th><th>Halimbawa</th></tr>
    </thead>
    <tbody>
        <tr><td>Secret key</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Secret key na may espasyo</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>otpauth:// link mula sa QR code</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Mas matimbang ang mga setting sa loob ng <code>otpauth://</code> link, gaya ng digits o period, kaysa sa mga option.</p>

<h2>Paano gumagana ang 2FA code</h2>
<p>Sumusunod ang mga code sa TOTP standard (RFC 6238), na ginagamit ng Google Authenticator, Microsoft Authenticator, Authy at ng karamihan sa mga website.</p>
<ol>
    <li>Ang secret key ay dine-decode mula Base32 tungo sa mga byte na pareho ninyong hawak ng website.</li>
    <li>Hinahati sa 30-segundong hakbang ang kasalukuyang oras, kaya iisang step number ang nakukuha ng lahat.</li>
    <li>Ang HMAC-SHA1 ng step number, gamit ang secret bilang key, ay pinaiikli sa isang 6-digit na numero.</li>
    <li>Ginagawa rin ng website ang parehong kalkulasyon. Kapag nagtugma ang mga numero, naka-log in ka na.</li>
</ol>
<p>Dahil oras at secret lang ang kailangan, gumagana ang mga code kahit offline. Siguraduhin lang na tama ang orasan ng iyong device.</p>

<h2>Ingatan ang iyong secret</h2>
<ul>
    <li>Kasing-sensitibo ng password ang 2FA secret. Sinumang may hawak nito ay makakagawa ng iyong mga code.</li>
    <li>Itabi ang mga backup sa password manager o sa naka-encrypt na note, huwag sa karaniwang email o chat.</li>
    <li>Mag-paste lang ng mga secret sa mga tool na tumatakbo sa iyong browser, tulad nito.</li>
</ul>
