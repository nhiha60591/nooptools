{{-- privacy page content (fil). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Ipinapaliwanag ng patakarang ito kung anong impormasyon ang kinokolekta ng {{ config('app.name') }} (“kami”) kapag ginamit mo ang {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (ang “site”), bakit namin ito kinokolekta at kung anong mga pagpipilian ang mayroon ka.</p>

<h2>Sa madaling salita</h2>
<ul>
    <li>Tumatakbo ang mga tool sa iyong browser. <strong>Ang tina-type, idinidikit o binubuksan mo sa isang tool ay pinoproseso sa iyong device at hindi kailanman ipinapadala sa aming mga server.</strong></li>
    <li>Nang may pahintulot mo kung saan ito hinihingi ng batas, gumagamit kami ng Google Analytics para bilangin ang mga pagbisita at makita kung aling mga tool ang ginagamit.</li>
    <li>Kung gagawa ka ng account, iniimbak namin ang mga detalyeng kailangan para patakbuhin ito.</li>
    <li>Hindi namin ibinebenta ang iyong personal na impormasyon.</li>
</ul>

<h2>Data na inilalagay mo sa mga tool</h2>
<p>Ang teksto, file, larawan at setting na inilalagay mo sa isang tool ay pinoproseso ng code na tumatakbo sa iyong browser. Hindi namin ito ina-upload, iniimbak o itinatala. May ilang tool na nagtatabi ng iyong pinakahuling input o mga kagustuhan sa local storage ng browser para naroon pa rin ito pagbalik mo; maaari mo itong burahin anumang oras sa mga setting ng browser.</p>

<h2>Impormasyong awtomatikong kinokolekta</h2>
<h3>Mga log ng server</h3>
<p>Tulad ng karamihan sa mga website, itinatala ng aming hosting infrastructure ang pangunahing impormasyon ng kahilingan gaya ng iyong IP address, uri ng browser, hiniling na pahina at oras ng kahilingan. Ginagamit namin ito para panatilihing ligtas at gumagana ang site, at iniingatan lang ito hangga’t kailangan para sa mga layuning iyon.</p>

<h3>Analytics</h3>
<p>Gumagamit kami ng Google Analytics, na nilo-load sa pamamagitan ng Google Tag Manager, para maunawaan kung paano ginagamit ang site: halimbawa, aling mga pahina ang binibisita, saan humigit-kumulang nagmumula ang mga bisita at anong uri ng device ang gamit nila. Nakakatulong ito sa amin na magpasya kung aling mga tool ang pagagandahin. Hindi natatanggap ng Google Analytics ang nilalamang inilalagay mo sa mga tool.</p>
<p>Ang mga bisita sa European Economic Area, United Kingdom at Switzerland ay hindi sinusubaybayan gamit ang analytics cookies maliban kung tanggapin nila ang mga ito sa aming cookie banner. Kahit sino ay maaaring tumanggap o tumanggi sa analytics cookies sa banner at baguhin ang pinili sa ibang pagkakataon gamit ang link na “Mga setting ng cookie” sa footer. Kapag tinanggihan ang analytics cookies, maaari pa ring makatanggap ang Google ng mga pangunahing signal na walang cookie at hindi ka nakikilala. Alamin pa ang tungkol sa <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">kung paano ginagamit ng Google ang impormasyon mula sa mga site na gumagamit ng mga serbisyo nito</a>.</p>

<h2>Cookies at local storage</h2>
<table>
    <thead>
        <tr><th>Pangalan</th><th>Layunin</th><th>Uri</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Tinatandaan ang wikang pinili mo</td><td>Kailangan</td></tr>
        <tr><td>Session at <code>XSRF-TOKEN</code></td><td>Pinapanatili kang naka-sign in at pinoprotektahan ang mga form laban sa pamemeke</td><td>Kailangan</td></tr>
        <tr><td>Hitsura, pinili sa cookie at mga setting ng tool (local storage)</td><td>Tinatandaan ang dark mode, ang pinili mo sa cookie at ang iyong mga kagustuhan</td><td>Kailangan</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: pinag-iiba ang mga bisita at session</td><td>Analytics, may pahintulot lang kung kinakailangan</td></tr>
    </tbody>
</table>

<h2>Mga account</h2>
<p>Magagamit mo ang lahat ng tool nang walang account. Kung magpaparehistro ka, iniimbak namin ang iyong pangalan, email address, password na ligtas na naka-hash at, kung bubuksan mo, ang mga detalye ng two-factor authentication at passkey. Ginagamit lang namin ang impormasyong ito para ibigay ang iyong account, panatilihin itong ligtas at magpadala ng mga mensahe tungkol dito, gaya ng pag-verify ng email at pag-reset ng password. Maaari mong burahin ang iyong account anumang oras sa mga setting ng account, at aalisin ang impormasyong ito.</p>

<h2>Mga legal na batayan</h2>
<p>Kung saan umiiral ang GDPR o katulad na batas, umaasa kami sa iyong pahintulot para sa analytics cookies, sa pagtupad ng aming kasunduan sa iyo para sa mga account, at sa aming lehitimong interes na panatilihing ligtas at gumagana ang site para sa mga log ng server at kailangang cookies.</p>

<h2>Pagbabahagi</h2>
<p>Nagbabahagi lang kami ng impormasyon sa mga service provider na tumutulong magpatakbo ng site, gaya ng aming hosting provider, serbisyo sa pagpapadala ng email at Google para sa analytics, at hangga’t kailangan lang para sa kanilang serbisyo. Maaari rin kaming magbunyag ng impormasyon kung hinihingi ng batas. Hindi kami nagbebenta o nagpapaupa ng personal na impormasyon. Maaaring iproseso ng ilang provider ang data sa labas ng iyong bansa, nang may mga proteksyong hinihingi ng naaangkop na batas.</p>

<h2>Pagtatago ng data</h2>
<p>Iniingatan ang impormasyon ng account hanggang burahin mo ang account. Iniingatan ang mga log ng server nang limitadong panahon para sa seguridad at pag-troubleshoot. Iniingatan ang analytics data ayon sa panahong itinakda sa Google Analytics.</p>

<h2>Ang iyong mga karapatan</h2>
<p>Depende sa kung saan ka nakatira, maaaring may karapatan kang i-access, itama, burahin o i-export ang iyong personal na impormasyon, tumutol o limitahan kung paano namin ito ginagamit, at bawiin ang iyong pahintulot anumang oras. Maaari ka ring magreklamo sa lokal na awtoridad sa proteksyon ng data. Para gumawa ng kahilingan, mag-email sa <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Mga bata</h2>
<p>Hindi para sa mga batang wala pang 13 taong gulang ang site, o wala pang 16 kung saan mas mataas na edad ang itinakda ng lokal na batas, at hindi namin sadyang kinokolekta ang kanilang personal na impormasyon. Hindi para sa kanila ang mga account.</p>

<h2>Mga pagbabago sa patakarang ito</h2>
<p>Maaari naming i-update ang patakarang ito habang nagbabago ang site. Babaguhin namin ang petsang “Huling na-update” sa itaas at, para sa mahahalagang pagbabago, gagawa kami ng makatwirang pagsisikap na ipaalam sa iyo.</p>

<h2>Makipag-ugnayan</h2>
<p>May tanong tungkol sa patakarang ito? Mag-email sa <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Kung naiiba ang isang salin ng patakarang ito sa bersyong Ingles, ang bersyong Ingles ang mananaig.</p>
