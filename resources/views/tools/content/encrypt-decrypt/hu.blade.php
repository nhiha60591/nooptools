{{-- encrypt-decrypt page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Szöveg titkosítása és visszafejtése jelszóval</h2>
<p>Egy jegyzetet, kulcsot vagy bizalmas üzenetet szeretne megosztani nem megbízható csatornán? Titkosítsa itt jelszóval, küldje el az eredményt, a jelszót pedig más úton adja meg. A másik személy ezen az oldalon fejtheti vissza.</p>

<h2>Hogyan működik?</h2>
<ul>
    <li>A szöveg AES-256-GCM módszerrel titkosítódik, ami egy modern szabvány, és a módosítást is észleli.</li>
    <li>A kulcsot a jelszóból PBKDF2-SHA-256 módszerrel, 250 000 körben állítjuk elő.</li>
    <li>Minden alkalommal véletlenszerű sót (salt) és IV-t adunk hozzá, így ugyanaz a szöveg is más eredményt ad.</li>
    <li>Minden a böngészőben fut: sem a szöveg, sem a jelszó nem kerül el sehova.</li>
</ul>

<h2>Szöveg titkosítása lépésenként</h2>
<ol>
    <li>Válassza a Titkosítás lehetőséget, és írjon be egy erős jelszót.</li>
    <li>Illessze be a szöveget a Bemenet panelbe.</li>
    <li>Másolja ki a titkosított szöveget. Az olvasáshoz válassza a Visszafejtés lehetőséget, adja meg ugyanazt a jelszót, és illessze be a szöveget.</li>
</ol>
