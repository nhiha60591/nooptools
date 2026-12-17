{{-- hash-generator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zalisha hashi za MD5, SHA-1, SHA-256 na SHA-512</h2>
<p>Kitendakazi cha hash hubadilisha maandishi yoyote kuwa alama ya kidijitali yenye urefu usiobadilika. Ingizo lile lile hutoa hash ile ile kila mara, na hata mabadiliko ya herufi moja hutoa hash tofauti kabisa. Tumia hashi kulinganisha faili na mifuatano, kuthibitisha vipakuliwa au kuunda funguo za cache.</p>

<h2>Unaweza kufanya nini na kizalishaji hiki cha hash?</h2>
<ul>
    <li>Pata MD5, SHA-1, SHA-256, SHA-384 na SHA-512 za maandishi yako kwa wakati mmoja.</li>
    <li>Hesabu hash ya lugha yoyote na emoji: maandishi husimbwa kwanza kwa UTF-8, kama lugha nyingi za programu zinavyofanya.</li>
    <li>Onyesha hashi katika heksadesimali ya herufi ndogo au kubwa.</li>
</ul>

<h2>Jinsi ya kuzalisha hash</h2>
<ol>
    <li>Bandika maandishi yako kwenye kidirisha cha Ingizo, au bofya Fungua faili.</li>
    <li>Nakili hash unayohitaji kutoka kwenye kidirisha cha Matokeo.</li>
</ol>

<h2>Nitumie hash ipi?</h2>
<p>Tumia SHA-256 au yenye nguvu zaidi kwa chochote kinachohusiana na usalama. MD5 na SHA-1 zimevunjwa kwa madhumuni ya usalama, lakini bado zinafaa kama hundi za haraka. Ili kuhifadhi nywila, usitumie hash hizi peke yake: tumia hash ya nywila polepole kama bcrypt au Argon2.</p>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />
