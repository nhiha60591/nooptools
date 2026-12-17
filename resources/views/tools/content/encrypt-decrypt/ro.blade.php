{{-- encrypt-decrypt page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Criptează și decriptează text cu o parolă</h2>
<p>Trebuie să trimiți o notiță, o cheie sau un mesaj privat printr-un canal nesigur? Criptează-l aici cu o parolă, trimite rezultatul și împărtășește parola pe altă cale. Cealaltă persoană îl decriptează pe această pagină.</p>

<h2>Cum funcționează?</h2>
<ul>
    <li>Textul este criptat cu AES-256-GCM, un standard modern care detectează și modificările neautorizate.</li>
    <li>Cheia este generată din parola ta cu PBKDF2-SHA-256 și 250.000 de runde.</li>
    <li>La fiecare criptare se adaugă un salt și un IV aleatorii, astfel încât același text produce un rezultat diferit.</li>
    <li>Totul rulează în browserul tău: nici textul, nici parola nu sunt trimise nicăieri.</li>
</ul>

<h2>Cum criptezi un text</h2>
<ol>
    <li>Alege Criptează și introdu o parolă puternică.</li>
    <li>Lipește textul în panoul Intrare.</li>
    <li>Copiază textul criptat. Pentru a-l citi, alege Decriptează, introdu aceeași parolă și lipește-l acolo.</li>
</ol>
