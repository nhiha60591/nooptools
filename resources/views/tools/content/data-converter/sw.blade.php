{{-- data-converter page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Geuza kati ya JSON, YAML, XML na CSV</h2>
<p>Hamisha data kati ya miundo bila kuandika hati yoyote. Geuza jibu la JSON la API kuwa YAML kwa faili la usanidi, geuza usafirishaji wa CSV kuwa JSON kwa programu yako, au geuza mlisho wa XML kuwa JSON unaoweza kuufanyia kazi.</p>

<h2>Unaweza kufanya nini na kigeuzi hiki?</h2>
<ul>
    <li>Geuza upande wowote kati ya JSON, YAML, XML na CSV.</li>
    <li>Bofya Badilisha ili kugeuza matokeo kuwa ingizo na kubadilisha mwelekeo.</li>
    <li>Pata namba na thamani za kweli/si kweli kutoka CSV na XML kama namba halisi na thamani za boolean katika JSON na YAML.</li>
    <li>Pata hitilafu iliyo wazi yenye namba ya safu pale faili la CSV linapokuwa na kasoro.</li>
    <li>Pakua matokeo kwa kiendelezi sahihi.</li>
</ul>

<h2>Jinsi ya kugeuza data</h2>
<ol>
    <li>Bandika data yako kwenye kidirisha cha Ingizo, au bofya Fungua faili.</li>
    <li>Chagua miundo ya Kutoka na Kuelekea.</li>
    <li>Nakili matokeo au yapakue.</li>
</ol>

<h2>Nitumie muundo gani?</h2>
<table>
    <thead><tr><th>Muundo</th><th>Unafaa zaidi kwa</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API na programu za wavuti</td></tr>
        <tr><td>YAML</td><td>Faili za usanidi ambazo watu huhariri, kama Docker Compose, Kubernetes na mifumo ya CI</td></tr>
        <tr><td>XML</td><td>API za zamani, milisho na hati zenye sifa</td></tr>
        <tr><td>CSV</td><td>Jedwali za lahajedwali kama Excel na Google Sheets</td></tr>
    </tbody>
</table>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />
