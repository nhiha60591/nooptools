{{-- hash-generator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generează hash-uri MD5, SHA-1, SHA-256 și SHA-512</h2>
<p>O funcție hash transformă orice text într-o amprentă de lungime fixă. Aceeași intrare produce întotdeauna același hash, iar chiar și o modificare a unei singure litere produce un hash complet diferit. Folosește hash-urile pentru a compara fișiere și șiruri de caractere, pentru a verifica descărcări sau pentru a crea chei de cache.</p>

<h2>Ce poți face cu acest generator de hash-uri?</h2>
<ul>
    <li>Obții simultan MD5, SHA-1, SHA-256, SHA-384 și SHA-512 pentru textul tău.</li>
    <li>Calculezi hash-ul oricărei limbi și al emoji-urilor: textul este mai întâi codificat în UTF-8, așa cum fac majoritatea limbajelor de programare.</li>
    <li>Afișezi hash-urile în format hexadecimal cu litere mici sau mari.</li>
</ul>

<h2>Cum generezi un hash</h2>
<ol>
    <li>Lipește textul în panoul Intrare sau fă clic pe Deschide fișier.</li>
    <li>Copiază hash-ul de care ai nevoie din panoul Ieșire.</li>
</ol>

<h2>Ce hash ar trebui să folosesc?</h2>
<p>Folosește SHA-256 sau un algoritm mai puternic pentru orice lucru legat de securitate. MD5 și SHA-1 sunt compromise din punct de vedere al securității, dar rămân potrivite ca sume de control rapide. Pentru a stoca parole, nu folosi niciunul dintre aceste hash-uri de unul singur: folosește un algoritm lent pentru parole, precum bcrypt sau Argon2.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
