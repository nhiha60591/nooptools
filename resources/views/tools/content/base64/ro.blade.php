{{-- base64 page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codifică și decodifică Base64</h2>
<p>Base64 scrie orice date folosind doar litere, cifre, <code>+</code> și <code>/</code>, astfel încât poate circula în siguranță prin e-mail, JSON, URL-uri și anteturi HTTP. Folosește acest instrument pentru a codifica text în Base64 sau pentru a decoda un șir Base64 înapoi în text.</p>

<h2>Ce poți face cu acest instrument?</h2>
<ul>
    <li>Codifică text în Base64 și decodifică Base64 în text, cu suport complet UTF-8 pentru diacritice, emoji și scrieri care nu folosesc alfabetul latin.</li>
    <li>Folosește varianta sigură pentru URL, care scrie <code>-</code> și <code>_</code> în loc de <code>+</code> și <code>/</code>, pentru URL-uri și JWT-uri.</li>
    <li>Apasă pe Inversează pentru a decodifica ceea ce tocmai ai codificat sau invers.</li>
</ul>

<h2>Cum codifici sau decodifici Base64</h2>
<ol>
    <li>Lipește textul sau șirul Base64 în panoul de intrare.</li>
    <li>Alege Codifică sau Decodifică și activează varianta sigură pentru URL dacă ai nevoie de ea.</li>
    <li>Copiază rezultatul.</li>
</ol>

<h2>Base64 nu este criptare</h2>
<p>Oricine poate decodifica Base64, așa că nu îl folosi niciodată pentru a ascunde parole sau secrete. De asemenea, mărește datele cu aproximativ o treime: fiecare 3 octeți devin 4 caractere.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
