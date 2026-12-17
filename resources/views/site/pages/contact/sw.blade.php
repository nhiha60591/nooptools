{{-- contact page content (sw). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Tunasoma kila ujumbe. Njia ya haraka zaidi ya kutufikia ni barua pepe:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Cha kujumuisha</h2>
<ul>
    <li><strong>Ripoti za hitilafu:</strong> anwani ya zana, ulichoweka, ulichotarajia na kilichotokea badala yake. Tafadhali usitume taarifa nyeti.</li>
    <li><strong>Marekebisho ya tafsiri:</strong> ukurasa, lugha na maneno unayopendekeza.</li>
    <li><strong>Mawazo ya zana:</strong> unachojaribu kufanya na jinsi unavyokifanya sasa.</li>
    <li><strong>Maombi ya faragha:</strong> barua pepe ya akaunti yako, kama unayo, na unachotaka tufanye. Angalia <a href="{{ route('site.privacy') }}">Sera ya Faragha</a> kuhusu haki zako.</li>
</ul>

<p>Kwa kawaida tunajibu ndani ya siku chache za kazi. Tunaweza kujibu kwa Kiingereza na huenda tukatumia zana za tafsiri kujibu kwa lugha nyingine.</p>
