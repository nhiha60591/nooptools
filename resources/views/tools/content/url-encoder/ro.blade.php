{{-- url-encoder page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codificarea și decodificarea URL-urilor</h2>
<p>URL-urile pot conține doar un set limitat de caractere. Spațiile, diacriticele și simbolurile precum <code>&amp;</code> sau <code>=</code> trebuie codificate procentual, de exemplu un spațiu devine <code>%20</code>. Folosește acest instrument pentru a codifica valori pentru șirurile de interogare sau pentru a decodifica un URL codificat și a-l putea citi.</p>

<h2>Ce poți face cu acest instrument?</h2>
<ul>
    <li>Codifici o singură valoare (componentă de URL) sau un URL complet.</li>
    <li>Decodifici text codificat procentual, inclusiv <code>+</code> folosit pentru spații în datele din formulare.</li>
    <li>Codifici sau decodifici o listă: fiecare linie este procesată separat.</li>
    <li>Dai clic pe Inversează pentru a anula ultima operație.</li>
</ul>

<h2>Cum codifici sau decodifici un URL</h2>
<ol>
    <li>Lipește textul sau URL-ul în panoul de intrare.</li>
    <li>Alege Codifică sau Decodifică, apoi componentă de URL sau URL complet.</li>
    <li>Copiază rezultatul.</li>
</ol>

<h2>Componentă de URL sau URL complet?</h2>
<p>Alege <strong>Componentă de URL</strong> pentru o valoare pe care o pui într-un URL, cum ar fi un termen de căutare: codifică fiecare caracter special, inclusiv <code>/</code>, <code>?</code> și <code>&amp;</code>. Alege <strong>URL complet</strong> pentru o adresă întreagă: păstrează caracterele care dau structură unui URL, astfel încât linkul să funcționeze în continuare.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
