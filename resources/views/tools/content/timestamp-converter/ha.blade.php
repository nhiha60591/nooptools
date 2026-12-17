{{-- timestamp-converter page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Maida lokutan Unix da kwanan wata</h2>
<p>Lokacin Unix yana ƙidaya dakiku tun daga 1 ga Janairu 1970 da ƙarfe 00:00 UTC. Rajistan bayanai, bayanan ajiya da APIs suna amfani da shi saboda gajere ne kuma ba shi da yankin lokaci. Wannan kayan aiki yana mayar da lokacin Unix zuwa kwanan wata mai sauƙin karantawa, kuma yana mayar da kwanan wata zuwa lokacin Unix.</p>

<h2>Me za ka iya yi da wannan mai canzawa?</h2>
<ul>
    <li>Liƙa dakiku na Unix, Unix milliseconds ko kwanan wata kamar <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Ga lokaci a dakiku, milliseconds, ISO 8601, UTC da yankin lokacinka a lokaci ɗaya.</li>
    <li>Ga tsawon lokacin da ya wuce, ko nisan lokacin da ke gaba.</li>
</ul>

<h2>Yadda ake canza lokacin Unix</h2>
<ol>
    <li>Liƙa lokacin Unix ko kwanan wata a cikin sashen Shigarwa. Danna Samfuri don gwada ɗaya.</li>
    <li>Karanta kowane tsari a sashen Fitarwa, sannan ka kwafi wanda kake buƙata.</li>
</ol>

<h2>Tsarin lokacin Unix</h2>
<table>
    <thead><tr><th>Tsari</th><th>Misali</th><th>Ana amfani da shi a</th></tr></thead>
    <tbody>
        <tr><td>Dakiku na Unix (lambobi 10)</td><td><code>1767225600</code></td><td>Yawancin bayanan ajiya, PHP, Python, JWT</td></tr>
        <tr><td>Unix milliseconds (lambobi 13)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIs</td></tr>
    </tbody>
</table>
