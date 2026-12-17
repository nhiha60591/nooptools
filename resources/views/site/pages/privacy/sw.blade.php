{{-- privacy page content (sw). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Sera hii inaeleza taarifa ambazo {{ config('app.name') }} (“sisi”) hukusanya unapotumia {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (“tovuti”), kwa nini tunazikusanya na chaguo ulizo nazo.</p>

<h2>Kwa ufupi</h2>
<ul>
    <li>Zana zinaendeshwa kwenye kivinjari chako. <strong>Unachoandika, kubandika au kufungua kwenye zana huchakatwa kwenye kifaa chako na hakitumwi kamwe kwenye seva zetu.</strong></li>
    <li>Kwa idhini yako pale sheria inapohitaji, tunatumia Google Analytics kuhesabu ziara na kuona zana zipi zinatumika.</li>
    <li>Ukifungua akaunti, tunahifadhi taarifa zinazohitajika kuiendesha.</li>
    <li>Hatuuzi taarifa zako binafsi.</li>
</ul>

<h2>Data unayoweka kwenye zana</h2>
<p>Maandishi, faili, picha na mipangilio unayoweka kwenye zana huchakatwa na msimbo unaoendeshwa kwenye kivinjari chako. Hatuzipakii, hatuzihifadhi wala hatuzirekodi. Baadhi ya zana huhifadhi ingizo lako la hivi karibuni au mapendeleo yako kwenye hifadhi ya ndani ya kivinjari ili yawepo ukirudi; unaweza kuyafuta wakati wowote kwenye mipangilio ya kivinjari.</p>

<h2>Taarifa zinazokusanywa kiotomatiki</h2>
<h3>Kumbukumbu za seva</h3>
<p>Kama tovuti nyingi, miundombinu yetu ya upangishaji hurekodi taarifa za msingi za maombi kama anwani yako ya IP, aina ya kivinjari, ukurasa ulioombwa na muda wa ombi. Tunazitumia kuweka tovuti salama na ikifanya kazi, na tunazihifadhi kwa muda unaohitajika kwa madhumuni hayo tu.</p>

<h3>Takwimu</h3>
<p>Tunatumia Google Analytics, inayopakiwa kupitia Google Tag Manager, kuelewa jinsi tovuti inavyotumika: kwa mfano kurasa zinazotembelewa, mahali wageni wanapotoka kwa makadirio na aina ya kifaa wanachotumia. Hii hutusaidia kuamua zana zipi tuziboreshe. Google Analytics haipokei maudhui unayoweka kwenye zana.</p>
<p>Wageni katika Eneo la Kiuchumi la Ulaya, Uingereza na Uswisi hawafuatiliwi kwa vidakuzi vya takwimu isipokuwa wavikubali kwenye bango letu la vidakuzi. Mtu yeyote anaweza kukubali au kukataa vidakuzi vya takwimu kwenye bango na kubadilisha chaguo baadaye kupitia kiungo cha “Mipangilio ya vidakuzi” chini ya ukurasa. Vidakuzi vya takwimu vikikataliwa, Google bado inaweza kupokea ishara za msingi bila vidakuzi ambazo hazikutambulishi. Jifunze zaidi kuhusu <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">jinsi Google inavyotumia taarifa kutoka kwa tovuti zinazotumia huduma zake</a>.</p>

<h2>Vidakuzi na hifadhi ya ndani</h2>
<table>
    <thead>
        <tr><th>Jina</th><th>Madhumuni</th><th>Aina</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Hukumbuka lugha uliyochagua</td><td>Muhimu</td></tr>
        <tr><td>Kipindi na <code>XSRF-TOKEN</code></td><td>Hukuweka umeingia na hulinda fomu dhidi ya ughushi</td><td>Muhimu</td></tr>
        <tr><td>Mwonekano, chaguo la vidakuzi na mipangilio ya zana (hifadhi ya ndani)</td><td>Hukumbuka hali ya giza, chaguo lako la vidakuzi na mapendeleo yako</td><td>Muhimu</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: kutofautisha wageni na vipindi</td><td>Takwimu, kwa idhini tu pale inapohitajika</td></tr>
    </tbody>
</table>

<h2>Akaunti</h2>
<p>Unaweza kutumia zana zote bila akaunti. Ukijisajili, tunahifadhi jina lako, barua pepe, nenosiri lililofichwa kwa usalama (hash) na, ukiviwasha, taarifa za uthibitishaji wa hatua mbili na funguo za siri (passkeys). Tunatumia taarifa hizi tu kukupa akaunti, kuilinda na kukutumia ujumbe kuihusu, kama uthibitishaji wa barua pepe na kuweka upya nenosiri. Unaweza kufuta akaunti yako wakati wowote kwenye mipangilio, na taarifa hizi zitafutwa.</p>

<h2>Misingi ya kisheria</h2>
<p>Pale GDPR au sheria zinazofanana zinapotumika, tunategemea idhini yako kwa vidakuzi vya takwimu, utekelezaji wa makubaliano yetu nawe kwa akaunti, na maslahi yetu halali ya kuweka tovuti salama na ikifanya kazi kwa kumbukumbu za seva na vidakuzi muhimu.</p>

<h2>Kushiriki taarifa</h2>
<p>Tunashiriki taarifa tu na watoa huduma wanaotusaidia kuendesha tovuti, kama mtoa huduma wa upangishaji, huduma ya kutuma barua pepe na Google kwa takwimu, na kwa kiwango kinachohitajika kwa huduma zao tu. Tunaweza pia kufichua taarifa ikiwa sheria inahitaji. Hatuuzi wala hatukodishi taarifa binafsi. Baadhi ya watoa huduma wanaweza kuchakata data nje ya nchi yako, kwa kinga zinazotakiwa na sheria husika.</p>

<h2>Muda wa kuhifadhi</h2>
<p>Taarifa za akaunti huhifadhiwa hadi utakapofuta akaunti. Kumbukumbu za seva huhifadhiwa kwa muda mfupi kwa ajili ya usalama na utatuzi wa matatizo. Data ya takwimu huhifadhiwa kwa muda uliowekwa kwenye Google Analytics.</p>

<h2>Haki zako</h2>
<p>Kulingana na unakoishi, unaweza kuwa na haki ya kufikia, kusahihisha, kufuta au kuhamisha taarifa zako binafsi, kupinga au kuzuia jinsi tunavyozitumia, na kuondoa idhini yako wakati wowote. Unaweza pia kuwasilisha malalamiko kwa mamlaka ya ulinzi wa data ya eneo lako. Kutuma ombi, tuandikie kwa <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Watoto</h2>
<p>Tovuti hii haikulengi watoto walio chini ya miaka 13, au chini ya miaka 16 pale sheria ya eneo inapoweka umri wa juu zaidi, na hatukusanyi kwa makusudi taarifa zao binafsi. Akaunti hazikusudiwi kwao.</p>

<h2>Mabadiliko ya sera hii</h2>
<p>Tunaweza kusasisha sera hii kadiri tovuti inavyobadilika. Tutabadilisha tarehe ya “Ilisasishwa mwisho” juu na, kwa mabadiliko makubwa, tutajitahidi kwa njia inayofaa kukujulisha.</p>

<h2>Mawasiliano</h2>
<p>Una maswali kuhusu sera hii? Tuandikie kwa <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Tafsiri ya sera hii ikitofautiana na toleo la Kiingereza, toleo la Kiingereza ndilo litakalotumika.</p>
