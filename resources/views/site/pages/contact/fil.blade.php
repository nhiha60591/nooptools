{{-- contact page content (fil). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Binabasa namin ang bawat mensahe. Pinakamabilis kaming maabot sa email:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Ano ang isasama</h2>
<ul>
    <li><strong>Ulat ng bug:</strong> ang address ng tool, ang inilagay mo, ang inaasahan mo at ang nangyari sa halip. Huwag isama ang anumang sensitibong impormasyon.</li>
    <li><strong>Pagwawasto ng salin:</strong> ang pahina, ang wika at ang salitang iminumungkahi mo.</li>
    <li><strong>Ideya ng tool:</strong> kung ano ang gusto mong gawin at kung paano mo ito ginagawa ngayon.</li>
    <li><strong>Kahilingan sa privacy:</strong> ang email ng iyong account, kung mayroon, at kung ano ang gusto mong gawin namin. Tingnan ang <a href="{{ route('site.privacy') }}">Patakaran sa Privacy</a> para sa iyong mga karapatan.</li>
</ul>

<p>Karaniwan kaming sumasagot sa loob ng ilang araw ng trabaho. Maaari kaming sumagot sa Ingles at maaaring gumamit ng mga tool sa pagsasalin para sumagot sa ibang wika.</p>
