{{-- about page content (fil). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Ang {{ config('app.name') }} ay koleksyon ng maliliit at libreng tool para sa pang-araw-araw na gawain: pag-format at pag-validate ng code, pag-convert ng mga unit, kulay at petsa, pag-encode at pag-decode ng data, paggawa ng test value at pag-aayos ng teksto.</p>
<p>Ang {{ config('app.name') }} (isinusulat din bilang Noop Tools) ay isang independiyenteng proyekto. Hindi ito kaugnay ng nopTools o nopCommerce.</p>

<h2>Ginawa para hindi ka maabala</h2>
<ul>
    <li><strong>Mabilis.</strong> Agad na bumubukas ang bawat tool at nag-a-update habang nagta-type ka. Walang kailangang i-install at walang account na gagawin.</li>
    <li><strong>Libre.</strong> Libre ang lahat ng tool, walang limitasyon sa paggamit.</li>
    <li><strong>Sa maraming wika.</strong> Isinalin ang site sa {{ count(config('app.supported_locales')) }} wika para mas maraming tao ang makagamit nito sa sarili nilang wika.</li>
</ul>

<h2>Pribado mula sa disenyo</h2>
<p>Ganap na tumatakbo ang mga tool sa iyong browser. Ang teksto, file at value na inilalagay mo ay pinoproseso sa sarili mong device at hindi kailanman ina-upload sa aming mga server. Kaya ligtas mong magagamit ang mga ito sa code, log at iba pang data na ayaw mong ibahagi.</p>
<p>Gumagamit kami ng Google Analytics, nang may pahintulot mo lang kung saan ito hinihingi ng batas, para malaman kung aling mga tool ang kapaki-pakinabang. Ipinapaliwanag ng <a href="{{ route('site.privacy') }}">Patakaran sa Privacy</a> kung ano mismo ang kinokolekta.</p>

<h2>Makipag-ugnayan</h2>
<p>May nakita kang bug, maling salin o may ideya ka para sa bagong tool? Ipaalam sa amin sa <a href="{{ route('site.contact') }}">pahina ng pakikipag-ugnayan</a>.</p>
