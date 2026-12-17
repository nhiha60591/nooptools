{{-- sql-formatter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatează interogările SQL</h2>
<p>Lipește o interogare lungă, pe un singur rând, din codul tău, dintr-un jurnal ORM sau dintr-un raport de interogări lente, și obține SQL curat, cu o clauză pe fiecare rând. SQL-ul lizibil este mai ușor de revizuit, de depanat și de lipit într-un pull request.</p>

<h2>Ce poți face cu acest formatator SQL?</h2>
<ul>
    <li>Formatează pentru SQL standard, MySQL, PostgreSQL, SQLite, SQL Server sau Oracle PL/SQL.</li>
    <li>Scrie cuvintele cheie cu MAJUSCULE sau minuscule, sau păstrează-le așa cum le-ai scris.</li>
    <li>Indentează cu 2 spații, 4 spații sau tab-uri.</li>
    <li>Formatează mai multe instrucțiuni deodată, separate prin punct și virgulă.</li>
</ul>

<h2>Cum formatezi SQL</h2>
<ol>
    <li>Lipește SQL-ul în panoul Input sau fă clic pe Deschide fișier pentru a încărca un fișier <code>.sql</code>.</li>
    <li>Alege dialectul folosit de baza ta de date, scrierea cuvintelor cheie și indentarea.</li>
    <li>Copiază rezultatul sau descarcă-l ca fișier <code>.sql</code>.</li>
</ol>

<h2>Bine de știut</h2>
<p>Formatatorul modifică doar spațiile și scrierea cuvintelor cheie. Nu rulează niciodată interogarea și nu se conectează la nicio bază de date, așa că nu poate verifica dacă tabelele sau coloanele există.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
