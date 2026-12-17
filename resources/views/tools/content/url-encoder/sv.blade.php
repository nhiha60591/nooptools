{{-- url-encoder page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Koda och avkoda URL:er</h2>
<p>URL:er kan bara innehålla en begränsad uppsättning tecken. Mellanslag, accenter och symboler som <code>&amp;</code> eller <code>=</code> måste procentkodas, till exempel blir ett mellanslag <code>%20</code>. Använd det här verktyget för att koda värden till frågesträngar, eller för att avkoda en kodad URL och läsa den.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Koda ett enskilt värde (URL-komponent) eller en hel URL.</li>
    <li>Avkoda procentkodad text, inklusive <code>+</code> som används för mellanslag i formulärdata.</li>
    <li>Koda eller avkoda en lista: varje rad hanteras separat.</li>
    <li>Klicka på Byt för att vända på det du just gjorde.</li>
</ul>

<h2>Så här kodar eller avkodar du en URL</h2>
<ol>
    <li>Klistra in din text eller URL i rutan Indata.</li>
    <li>Välj Koda eller Avkoda, och URL-komponent eller Hel URL.</li>
    <li>Kopiera resultatet.</li>
</ol>

<h2>URL-komponent eller hel URL?</h2>
<p>Välj <strong>URL-komponent</strong> för ett värde som du lägger inuti en URL, till exempel en sökterm: då kodas varje specialtecken, inklusive <code>/</code>, <code>?</code> och <code>&amp;</code>. Välj <strong>Hel URL</strong> för en hel adress: då behålls de tecken som ger en URL dess struktur, så att länken fortfarande fungerar.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
