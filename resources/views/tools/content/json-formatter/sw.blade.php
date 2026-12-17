{{-- json-formatter page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Panga, thibitisha na punguza JSON</h2>
<p>Bandika JSON kutoka kwenye jibu la API, mstari wa kumbukumbu (log) au faili la mipangilio, kisha upate matokeo yaliyopangwa vizuri na rahisi kusoma. Kipangaji pia hukagua kama JSON ni sahihi na kukuonyesha mahali inapovunjika.</p>

<h2>Unaweza kufanya nini na kipangaji hiki cha JSON?</h2>
<ul>
    <li>Panga JSON kwa nafasi 2, nafasi 4 au tabo.</li>
    <li>Punguza JSON kuwa mstari mmoja ili kuokoa nafasi kwenye maombi na hifadhi.</li>
    <li>Panga funguo za object kwa mpangilio wa alfabeti, jambo linalorahisisha kulinganisha hati mbili.</li>
    <li>Tafuta makosa ya sintaksia haraka: ujumbe unatoa mstari na safu ya tatizo.</li>
    <li>Fungua faili la <code>.json</code> kutoka kwenye kompyuta yako na upakue matokeo.</li>
</ul>

<h2>Jinsi ya kupanga JSON</h2>
<ol>
    <li>Bandika JSON yako kwenye kidirisha cha Ingizo, au bofya Fungua faili.</li>
    <li>Chagua Panga au Punguza, pamoja na nafasi ya mkato unayotaka.</li>
    <li>Washa Panga funguo ikiwa unataka funguo ziwe kwa mpangilio wa alfabeti.</li>
    <li>Nakili matokeo au uyapakue kama faili la <code>.json</code>.</li>
</ol>

<h2>Makosa ya kawaida ya JSON</h2>
<table>
    <thead><tr><th>Kosa</th><th>Suluhisho</th></tr></thead>
    <tbody>
        <tr><td>Koma ya ziada mwishoni: <code>[1, 2,]</code></td><td>Ondoa koma iliyo baada ya kipengele cha mwisho.</td></tr>
        <tr><td>Nukuu moja: <code>{'a': 1}</code></td><td>Tumia nukuu mbili kwa funguo na nyuzi (strings).</td></tr>
        <tr><td>Funguo bila nukuu: <code>{a: 1}</code></td><td>Weka kila funguo ndani ya nukuu mbili.</td></tr>
        <tr><td>Maoni: <code>// note</code></td><td>Yaondoe. JSON hairuhusu maoni.</td></tr>
    </tbody>
</table>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />
