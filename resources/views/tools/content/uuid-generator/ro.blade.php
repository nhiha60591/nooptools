{{-- uuid-generator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generează UUID-uri și ULID-uri</h2>
<p>Creează ID-uri unice pentru rânduri din baze de date, resurse API, fișiere și date de test. Generează până la 500 deodată și copiază-le ca listă, câte unul pe linie.</p>

<h2>Ce poți face cu acest generator?</h2>
<ul>
    <li>Generează valori UUID v4 aleatorii, UUID v7 ordonate după timp sau ULID.</li>
    <li>Creează de la 1 la 500 de ID-uri deodată, cu litere mici sau mari.</li>
    <li>Obține ID-uri de la generatorul de numere aleatorii securizat al browserului tău.</li>
</ul>

<h2>Cum generezi UUID-uri</h2>
<ol>
    <li>Alege tipul și câte ID-uri ai nevoie.</li>
    <li>Apasă Generează pentru un lot nou.</li>
    <li>Copiază lista sau descarc-o ca fișier text.</li>
</ol>

<h2>UUID v4, UUID v7 sau ULID?</h2>
<table>
    <thead><tr><th>Tip</th><th>Exemplu</th><th>Cel mai potrivit pentru</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Utilizare generală, când ordinea nu contează</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Chei primare în baze de date: ID-urile noi se sortează după cele vechi, ceea ce menține indecșii rapizi</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>ID-uri scurte, sortabile, ușor de citit și de folosit în URL-uri</td></tr>
    </tbody>
</table>
