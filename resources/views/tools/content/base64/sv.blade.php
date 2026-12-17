{{-- base64 page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Koda och avkoda Base64</h2>
<p>Base64 skriver all data med bara bokstäver, siffror, <code>+</code> och <code>/</code>, så den kan skickas säkert via e-post, JSON, webbadresser och HTTP-headers. Använd det här verktyget för att koda text till Base64 eller avkoda en Base64-sträng tillbaka till text.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Koda text till Base64 och avkoda Base64 till text, med fullt stöd för UTF-8, inklusive accenter, emoji och icke-latinska skrivsystem.</li>
    <li>Använd den URL-säkra varianten, som skriver <code>-</code> och <code>_</code> i stället för <code>+</code> och <code>/</code>, för webbadresser och JWT:er.</li>
    <li>Klicka på Byt plats för att avkoda det du just kodat, eller tvärtom.</li>
</ul>

<h2>Så kodar eller avkodar du Base64</h2>
<ol>
    <li>Klistra in din text eller Base64-sträng i rutan Indata.</li>
    <li>Välj Koda eller Avkoda, och aktivera URL-säker om du behöver det.</li>
    <li>Kopiera resultatet.</li>
</ol>

<h2>Base64 är inte kryptering</h2>
<p>Vem som helst kan avkoda Base64, så använd aldrig det för att dölja lösenord eller hemligheter. Det gör dessutom data ungefär en tredjedel större: var 3 byte blir 4 tecken.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
