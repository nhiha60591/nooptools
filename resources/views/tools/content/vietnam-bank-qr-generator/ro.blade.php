{{-- vietnam-bank-qr-generator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Încasează prin transfer bancar cu un cod QR</h2>
<p>VietQR este standardul național de cod QR pentru transferurile bancare din Vietnam, administrat de NAPAS. Plătitorul scanează codul tău în aplicația sa bancară, vede banca, contul și numele tău completate automat și confirmă transferul. Nu apar greșeli de tastare și nu există taxe pentru codul QR.</p>
<p>Acest instrument creează coduri VietQR direct în browser. Numărul tău de cont și sumele nu sunt trimise niciodată către serverele noastre, iar codurile nu expiră.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Alege <strong>banca</strong> și introdu <strong>numărul de cont</strong>.</li>
    <li>Alege <strong>tipul</strong>: <strong>Static</strong>, ca plătitorul să introducă suma, sau <strong>Dinamic</strong>, pentru a include suma.</li>
    <li>Pentru un cod dinamic, introdu <strong>suma (VND)</strong>.</li>
    <li>Opțional, adaugă un <strong>ID de tranzacție</strong>, de exemplu un număr de comandă sau de factură, și o <strong>notă de transfer</strong>.</li>
    <li>Alege stilul <strong>punctelor</strong> și al <strong>colțurilor</strong>, <strong>culoarea</strong> și <strong>formatul</strong> imaginii.</li>
    <li>Apasă <strong>Descarcă</strong>, apoi scanează codul cu propria aplicație bancară pentru a verifica detaliile înainte de a-l trimite mai departe.</li>
</ol>

<h2>Static sau dinamic?</h2>
<table>
    <thead>
        <tr><th></th><th>Static</th><th>Dinamic</th></tr>
    </thead>
    <tbody>
        <tr><td>Conține</td><td>Banca și numărul de cont</td><td>Banca, numărul de cont și suma</td></tr>
        <tr><td>Suma</td><td>O introduce plătitorul</td><td>Este completată pentru plătitor</td></tr>
        <tr><td>Ideal pentru</td><td>Un afiș la tejghea, o tarabă sau o cutie de bacșișuri</td><td>Facturi, comenzi online, chirie și cheltuieli comune</td></tr>
        <tr><td>Reutilizare</td><td>Îl imprimi o dată și îl folosești pentru fiecare plată</td><td>Creezi un cod nou pentru fiecare sumă</td></tr>
    </tbody>
</table>
<p>Ambele tipuri pot include un ID de tranzacție și o notă de transfer. ID-ul tranzacției este adăugat la începutul notei, astfel încât apare în extrasul de cont și poți asocia fiecare plată cu comanda ei.</p>

<h2>Ce conține un cod VietQR</h2>
<p>Codul conține text în formatul EMVCo, folosit de bănci în toată lumea, cu aceste câmpuri:</p>
<ul>
    <li>ID-ul schemei VietQR și numărul de identificare al băncii (BIN) din 6 cifre, de exemplu <code>970436</code> pentru Vietcombank.</li>
    <li>Numărul tău de cont și codul de serviciu pentru un transfer către cont.</li>
    <li>Moneda (dongul vietnamez) și țara (Vietnam).</li>
    <li>Pentru un cod dinamic, suma.</li>
    <li>ID-ul tranzacției în câmpul de referință și nota de transfer, dacă le adaugi.</li>
    <li>O sumă de control, prin care aplicațiile bancare pot detecta dacă un cod a fost deteriorat sau modificat.</li>
</ul>

<h2>Sfaturi</h2>
<ul>
    <li>Scanează întotdeauna un cod nou cu propria aplicație bancară și verifică numele contului afișat.</li>
    <li>Folosește numărul de cont din aplicația bancară, nu numărul cardului.</li>
    <li>Păstrează notele de transfer scurte și fără diacritice. Diacriticele sunt eliminate automat.</li>
    <li>Când imprimi un cod static pentru tejghea, fă-l de cel puțin 3 cm lățime și păstrează-l plat și curat.</li>
</ul>
