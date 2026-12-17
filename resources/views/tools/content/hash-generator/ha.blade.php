{{-- hash-generator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Samar da hash na MD5, SHA-1, SHA-256 da SHA-512</h2>
<p>Aikin hash yana mayar da kowane rubutu zuwa alamar yatsa mai tsayin da bai canzawa. Shigarwa iri ɗaya koyaushe tana ba da hash iri ɗaya, kuma ko da canjin harafi ɗaya yana ba da hash daban gaba ɗaya. Yi amfani da hash wajen kwatanta fayiloli da kalmomi, duba saukar da fayiloli ko ƙirƙirar maɓallan cache.</p>

<h2>Me za ka iya yi da wannan janareta na hash?</h2>
<ul>
    <li>Samu MD5, SHA-1, SHA-256, SHA-384 da SHA-512 na rubutunka a lokaci guda.</li>
    <li>Yi hash na kowane harshe da emoji: ana fara canza rubutu zuwa UTF-8, kamar yadda yawancin harsunan shirye-shirye ke yi.</li>
    <li>Nuna hash ɗin a hexadecimal ƙanana ko manya.</li>
</ul>

<h2>Yadda ake samar da hash</h2>
<ol>
    <li>Liƙa rubutunka a cikin sashen Shigarwa, ko danna Buɗe fayil.</li>
    <li>Kwafi hash ɗin da kake buƙata daga sashen Fitarwa.</li>
</ol>

<h2>Wane hash ya kamata in yi amfani da shi?</h2>
<p>Yi amfani da SHA-256 ko wanda ya fi ƙarfi don duk abin da ya shafi tsaro. MD5 da SHA-1 sun karye don dalilan tsaro, amma har yanzu suna da kyau a matsayin checksum na gaggawa. Don adana kalmomin sirri, kada ka yi amfani da ɗaya daga cikin waɗannan hash ɗin shi kaɗai: yi amfani da hash ɗin kalmar sirri mai jinkiri kamar bcrypt ko Argon2.</p>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />
