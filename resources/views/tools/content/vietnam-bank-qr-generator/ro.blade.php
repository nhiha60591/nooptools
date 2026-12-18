{{-- vietnam-bank-qr-generator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Primește plăți prin transfer bancar cu un cod QR</h2>
<p>Băncile din Vietnam folosesc un standard comun de cod QR pentru transferuri, administrat de NAPAS, rețeaua națională de plăți. Plătitorul scanează codul tău în aplicația bancară, vede banca, contul și numele tău completate automat și confirmă transferul. Nu există greșeli de tastare și nu se percepe niciun comision pentru codul QR.</p>
<p>Acest instrument creează aceste coduri QR pentru transfer bancar direct în browser. Numărul contului și sumele nu sunt trimise niciodată către serverele noastre, iar codurile nu expiră.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Alege <strong>Banca</strong> și introdu <strong>Numărul contului</strong>.</li>
    <li>Alege <strong>Tipul</strong>: <strong>Static</strong>, pentru ca plătitorul să introducă suma, sau <strong>Dinamic</strong>, pentru a include suma.</li>
    <li>Pentru un cod dinamic, introdu <strong>Suma (VND)</strong>.</li>
    <li>Opțional, adaugă un <strong>ID al tranzacției</strong>, cum ar fi un număr de comandă sau de factură, și un <strong>Mesaj pentru transfer</strong>.</li>
    <li>Alege stilul pentru <strong>Puncte</strong> și <strong>Colțuri</strong>, <strong>Culoarea</strong> și <strong>Formatul</strong> imaginii.</li>
    <li>Apasă <strong>Descarcă</strong>, apoi scanează codul cu propria aplicație bancară pentru a verifica detaliile înainte de a-l distribui.</li>
</ol>

<h2>Static sau dinamic?</h2>
<table>
    <thead>
        <tr><th></th><th>Static</th><th>Dinamic</th></tr>
    </thead>
    <tbody>
        <tr><td>Conține</td><td>Banca și numărul contului</td><td>Banca, numărul contului și suma</td></tr>
        <tr><td>Suma</td><td>O introduce plătitorul</td><td>Este completată pentru plătitor</td></tr>
        <tr><td>Ideal pentru</td><td>Un afiș la casa unui magazin, o tarabă sau un borcan pentru bacșiș</td><td>Facturi, comenzi online, chirie și cheltuieli comune</td></tr>
        <tr><td>Reutilizare</td><td>Îl printezi o dată și îl folosești pentru fiecare plată</td><td>Creezi un cod nou pentru fiecare sumă</td></tr>
    </tbody>
</table>
<p>Ambele tipuri pot include un ID al tranzacției și un mesaj pentru transfer. ID-ul tranzacției este adăugat la începutul mesajului, astfel încât apare în extrasul de cont și poți asocia fiecare plată cu comanda ei.</p>

<h2>Ce conține un cod QR pentru transfer bancar</h2>
<p>Codul conține text în formatul EMVCo, folosit de bănci în întreaga lume, cu aceste câmpuri:</p>
<ul>
    <li>ID-ul schemei NAPAS și numărul de identificare bancară (BIN) de 6 cifre al băncii, de exemplu <code>970436</code> pentru Vietcombank.</li>
    <li>Numărul contului tău și codul serviciului pentru un transfer către un cont.</li>
    <li>Moneda (dongul vietnamez) și țara (Vietnam).</li>
    <li>Pentru un cod dinamic, suma.</li>
    <li>ID-ul tranzacției în câmpul de referință și mesajul transferului, dacă le adaugi.</li>
    <li>O sumă de control, pentru ca aplicațiile bancare să poată detecta dacănu codul a fost deteriorat sau modificat.</li>
</ul>

<h2>Sfaturi</h2>
<ul>
    <li>Scanează întotdeauna mai întâi un cod nou cu propria aplicație bancară și verifică numele contului afișat.</li>
    <li>Folosește numărul contului din aplicația bancară, nu numărul cardului.</li>
    <li>Păstrează mesajele transferului scurte și fără diacritice. Diacriticele sunt eliminate automat.</li>
    <li>Când printezi un cod static pentru un tejghea, fă-l de cel puțin 3 cm lățime și păstrează-l plat și curat.</li>
</ul>
