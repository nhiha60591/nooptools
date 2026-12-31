{{-- text-diff page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Află ce s-a schimbat între două texte</h2>
<p>Compară două versiuni ale unui contract, ale unui articol, ale unei liste sau ale unei bucăți de cod. Liniile adăugate și cele eliminate sunt colorate, iar cuvintele exacte care s-au schimbat ies în evidență.</p>

<h2>Cum compari două texte</h2>
<ol>
    <li>Lipește prima versiune în <strong>Text original</strong>.</li>
    <li>Lipește a doua versiune în <strong>Text modificat</strong>.</li>
    <li>Activează <strong>Ignoră majusculele</strong> sau <strong>Ignoră spațiile</strong> pentru a ascunde diferențele mici.</li>
    <li>Citește rezultatul sau descarcă-l ca fișier .diff.</li>
</ol>

<h2>Cum citești rezultatul</h2>
<table>
    <thead>
        <tr><th>Semn</th><th>Semnificație</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Linia există doar în textul original</td></tr>
        <tr><td><code>+</code></td><td>Linia există doar în textul modificat</td></tr>
        <tr><td>Fără semn</td><td>Linia există în ambele texte</td></tr>
    </tbody>
</table>
<p>O linie care a fost editată apare de două ori: o dată ca eliminată și o dată ca adăugată. Numerele din stânga sunt numerele ei de linie în fiecare text.</p>
