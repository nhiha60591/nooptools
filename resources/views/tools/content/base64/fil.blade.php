{{-- base64 page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-encode at i-decode ang Base64</h2>
<p>Gumagamit ang Base64 ng letra, numero, <code>+</code> at <code>/</code> lamang para isulat ang anumang datos, kaya ligtas itong maipapadala sa email, JSON, URL at HTTP header. Gamitin ang tool na ito para i-encode ang teksto sa Base64 o i-decode ang Base64 pabalik sa teksto.</p>

<h2>Ano ang magagawa mo gamit ang tool na ito?</h2>
<ul>
    <li>I-encode ang teksto sa Base64 at i-decode ang Base64 pabalik sa teksto, na may buong suporta sa UTF-8 para sa may tuldik, emoji at mga non-Latin na sulat.</li>
    <li>Gamitin ang URL-safe na bersyon, na sumusulat ng <code>-</code> at <code>_</code> sa halip na <code>+</code> at <code>/</code>, para sa mga URL at JWT.</li>
    <li>I-click ang Swap para i-decode ang kaka-encode mo lang, o baligtad.</li>
</ul>

<h2>Paano i-encode o i-decode ang Base64</h2>
<ol>
    <li>I-paste ang iyong teksto o Base64 string sa Input pane.</li>
    <li>Piliin ang Encode o Decode, at i-on ang URL-safe kung kailangan mo ito.</li>
    <li>Kopyahin ang resulta.</li>
</ol>

<h2>Hindi encryption ang Base64</h2>
<p>Kahit sino ay kayang i-decode ang Base64, kaya huwag itong gamitin para itago ang password o lihim na impormasyon. Dinaragdagan din nito ang laki ng datos nang humigit-kumulang isang ikatlo: ang bawat 3 byte ay nagiging 4 na karakter.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
