{{-- url-encoder page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-encode at i-decode ang mga URL</h2>
<p>Ang mga URL ay maaari lamang maglaman ng limitadong set ng mga character. Ang mga space, accent at simbolo tulad ng <code>&amp;</code> o <code>=</code> ay kailangang i-percent-encode, halimbawa ang space ay nagiging <code>%20</code>. Gamitin ang tool na ito para i-encode ang mga value para sa query string, o i-decode ang naka-encode na URL para mabasa ito.</p>

<h2>Ano ang magagawa mo sa tool na ito?</h2>
<ul>
    <li>I-encode ang isang value (URL component) o buong URL.</li>
    <li>I-decode ang percent-encoded na teksto, kasama ang <code>+</code> na ginagamit para sa space sa form data.</li>
    <li>I-encode o i-decode ang isang listahan: hiwalay na pinoproseso ang bawat linya.</li>
    <li>I-click ang Swap para baligtarin ang ginawa mo lang.</li>
</ul>

<h2>Paano i-encode o i-decode ang URL</h2>
<ol>
    <li>I-paste ang iyong teksto o URL sa Input pane.</li>
    <li>Piliin ang Encode o Decode, at URL component o Full URL.</li>
    <li>Kopyahin ang resulta.</li>
</ol>

<h2>URL component o full URL?</h2>
<p>Piliin ang <strong>URL component</strong> para sa value na ilalagay mo sa loob ng URL, gaya ng search term: ie-encode nito ang bawat espesyal na character, kasama ang <code>/</code>, <code>?</code> at <code>&amp;</code>. Piliin ang <strong>Full URL</strong> para sa buong address: pinapanatili nito ang mga character na nagbibigay ng istruktura sa URL, kaya gumagana pa rin ang link.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
