{{-- hash-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generera MD5-, SHA-1-, SHA-256- och SHA-512-hashar</h2>
<p>En hashfunktion omvandlar valfri text till ett fingeravtryck med fast längd. Samma indata ger alltid samma hash, och även en ändring av en enda bokstav ger en helt annan hash. Använd hashar för att jämföra filer och strängar, kontrollera nedladdningar eller skapa cachenycklar.</p>

<h2>Vad kan du göra med hashgeneratorn?</h2>
<ul>
    <li>Få MD5, SHA-1, SHA-256, SHA-384 och SHA-512 för din text samtidigt.</li>
    <li>Hasha valfritt språk och emojis: texten kodas först som UTF-8, precis som i de flesta programmeringsspråk.</li>
    <li>Visa hasharna i hexadecimalt format med gemener eller versaler.</li>
</ul>

<h2>Så här genererar du en hash</h2>
<ol>
    <li>Klistra in din text i rutan Indata, eller klicka på Öppna fil.</li>
    <li>Kopiera den hash du behöver från rutan Utdata.</li>
</ol>

<h2>Vilken hash ska jag använda?</h2>
<p>Använd SHA-256 eller starkare för allt som har med säkerhet att göra. MD5 och SHA-1 är bristfälliga ur säkerhetssynpunkt, men fungerar fortfarande bra som snabba kontrollsummor. För att lagra lösenord ska du inte använda någon av dessa hashar ensam: använd en långsam lösenordshash, till exempel bcrypt eller Argon2.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
