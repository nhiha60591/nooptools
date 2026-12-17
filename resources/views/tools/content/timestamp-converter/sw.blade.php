{{-- timestamp-converter page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Badilisha muhuri wa wakati wa Unix na tarehe</h2>
<p>Muhuri wa wakati wa Unix huhesabu sekunde tangu 1 Januari 1970 saa 00:00 UTC. Kumbukumbu za matukio (logs), hifadhidata na API hutumia muhuri huu kwa sababu ni fupi na hauna eneo la saa. Zana hii hugeuza muhuri wa wakati kuwa tarehe inayosomeka, na tarehe kurudi kuwa muhuri wa wakati.</p>

<h2>Unaweza kufanya nini na kigeuzi hiki?</h2>
<ul>
    <li>Bandika sekunde za Unix, milisekunde za Unix au tarehe kama <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Ona muda kwa sekunde, milisekunde, ISO 8601, UTC na eneo lako la saa, zote kwa wakati mmoja.</li>
    <li>Ona ni muda gani umepita tangu wakati huo, au ni muda gani utapita kabla ya wakati huo kufika.</li>
</ul>

<h2>Jinsi ya kubadilisha muhuri wa wakati</h2>
<ol>
    <li>Bandika muhuri wa wakati au tarehe kwenye sehemu ya Ingizo. Bofya Sampuli ili kujaribu mfano.</li>
    <li>Soma kila muundo kwenye sehemu ya Matokeo, kisha nakili ule unaohitaji.</li>
</ol>

<h2>Miundo ya muhuri wa wakati</h2>
<table>
    <thead><tr><th>Muundo</th><th>Mfano</th><th>Hutumiwa na</th></tr></thead>
    <tbody>
        <tr><td>Sekunde za Unix (tarakimu 10)</td><td><code>1767225600</code></td><td>Hifadhidata nyingi, PHP, Python, JWT</td></tr>
        <tr><td>Milisekunde za Unix (tarakimu 13)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API za JSON</td></tr>
    </tbody>
</table>
