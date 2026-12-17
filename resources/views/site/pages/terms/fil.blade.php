{{-- terms page content (fil). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Nalalapat ang mga tuntuning ito sa paggamit mo ng {{ config('app.name') }} (ang “site”) at ng mga tool nito. Sa paggamit ng site, sumasang-ayon ka sa mga ito. Kung hindi ka sang-ayon, huwag gamitin ang site.</p>

<h2>Paggamit ng mga tool</h2>
<p>Libre ang mga tool para sa personal at komersyal na paggamit. Nasa iyo ang lahat ng karapatan sa nilalamang inilalagay mo sa isang tool at sa mga resulta nito. Dahil tumatakbo ang mga tool sa iyong browser, ikaw ang responsable sa data na pinipili mong iproseso gamit ang mga ito.</p>

<h2>Katanggap-tanggap na paggamit</h2>
<p>Pakiusap, huwag:</p>
<ul>
    <li>gamitin ang site para lumabag sa batas o sa mga karapatan ng iba;</li>
    <li>subukang guluhin, i-overload o i-access nang walang pahintulot ang site o ang infrastructure nito;</li>
    <li>i-scrape o kopyahin ang site sa sukat na nakaaapekto sa availability nito, o angkinin ang mga pahina nito bilang iyo.</li>
</ul>

<h2>Mga account</h2>
<p>Kung gagawa ka ng account, panatilihing ligtas ang iyong mga detalye sa pag-sign in at ipaalam sa amin kung pinaghihinalaan mong may ibang gumamit nito. Ikaw ang responsable sa aktibidad sa iyong account. Maaari naming suspindihin o isara ang mga account na lumalabag sa mga tuntuning ito. Maaari mong burahin ang iyong account anumang oras sa mga setting ng account.</p>

<h2>Ibinibigay ang mga resulta nang “as is”</h2>
<p>Pinagsisikapan naming maging tumpak ang mga tool, pero maaaring may mali ang mga conversion, kalkulasyon, ginawang value at iba pang resulta. Suriin ang mahahalagang resulta bago umasa sa mga ito, lalo na para sa mga desisyong pampinansyal, legal, medikal, pangkaligtasan o pangseguridad. Ang mga value mula sa generator, gaya ng password at identifier, ay ginagawa ng iyong browser; ikaw ang magpasya kung tugma ang mga ito sa iyong mga kinakailangan sa seguridad.</p>
<p>Ang site at ang mga tool nito ay ibinibigay nang “as is” at “as available”, nang walang anumang warranty, tahasan man o ipinahihiwatig, kabilang ang mga warranty ng katumpakan, pagiging angkop sa partikular na layunin at hindi paglabag.</p>

<h2>Limitasyon ng pananagutan</h2>
<p>Hanggang sa pinakamalawak na pinapayagan ng batas, hindi mananagot ang {{ config('app.name') }} sa anumang hindi direkta, nagkataon, espesyal, kinahinatnan o parusang pinsala, o sa anumang pagkawala ng data, kita o revenue na nagmumula sa paggamit mo, o hindi mo magamit, ang site o ang mga tool nito. Walang anuman sa mga tuntuning ito ang naglilimita sa pananagutang hindi maaaring limitahan sa ilalim ng naaangkop na batas.</p>

<h2>Ang aming nilalaman</h2>
<p>Ang disenyo, teksto, code at branding ng site ay pag-aari ng {{ config('app.name') }} at ng mga licensor nito. Maaari kang mag-link sa anumang pahina ng site.</p>

<h2>Mga link at serbisyo ng third party</h2>
<p>Maaaring mag-link ang site sa ibang website at gumagamit ito ng mga serbisyo ng third party na inilalarawan sa aming <a href="{{ route('site.privacy') }}">Patakaran sa Privacy</a>. Hindi kami responsable sa nilalaman o mga gawi ng ibang website.</p>

<h2>Mga pagbabago</h2>
<p>Maaari naming baguhin ang site, magdagdag o mag-alis ng mga tool at i-update ang mga tuntuning ito. Kapag nag-update kami, babaguhin namin ang petsang “Huling na-update” sa itaas. Ang patuloy na paggamit ng site pagkatapos ng pagbabago ay nangangahulugang tinatanggap mo ang na-update na mga tuntunin.</p>

<h2>Makipag-ugnayan</h2>
<p>May tanong tungkol sa mga tuntuning ito? Mag-email sa <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Kung naiiba ang isang salin ng mga tuntuning ito sa bersyong Ingles, ang bersyong Ingles ang mananaig.</p>
