{{-- vietnam-bank-qr-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ta emot betalning via banköverföring med en QR-kod</h2>
<p>VietQR är Vietnams nationella QR-standard för banköverföringar och drivs av NAPAS. Betalaren skannar din kod i sin bankapp, ser din bank, ditt konto och ditt namn ifyllda och bekräftar överföringen. Inga skrivfel och inga avgifter för själva QR-koden.</p>
<p>Det här verktyget skapar VietQR-koder i din webbläsare. Ditt kontonummer och dina belopp skickas aldrig till våra servrar, och koderna slutar aldrig gälla.</p>

<h2>Så här använder du det</h2>
<ol>
    <li>Välj din <strong>bank</strong> och ange ditt <strong>kontonummer</strong>.</li>
    <li>Välj <strong>typ</strong>: <strong>Statisk</strong> om betalaren ska ange beloppet, eller <strong>Dynamisk</strong> om beloppet ska ingå.</li>
    <li>För en dynamisk kod anger du <strong>beloppet (VND)</strong>.</li>
    <li>Du kan också lägga till ett <strong>transaktions-ID</strong>, till exempel ett order- eller fakturanummer, och ett <strong>överföringsmeddelande</strong>.</li>
    <li>Välj stil för <strong>punkter</strong> och <strong>hörn</strong>, <strong>färg</strong> och bildens <strong>format</strong>.</li>
    <li>Klicka på <strong>Ladda ner</strong> och skanna sedan koden med din egen bankapp för att kontrollera uppgifterna innan du delar den.</li>
</ol>

<h2>Statisk eller dynamisk?</h2>
<table>
    <thead>
        <tr><th></th><th>Statisk</th><th>Dynamisk</th></tr>
    </thead>
    <tbody>
        <tr><td>Innehåller</td><td>Bank och kontonummer</td><td>Bank, kontonummer och belopp</td></tr>
        <tr><td>Belopp</td><td>Betalaren skriver in det</td><td>Ifyllt åt betalaren</td></tr>
        <tr><td>Passar bäst för</td><td>En skylt vid butiksdisken, en marknadsstånd eller en dricksburk</td><td>Fakturor, nätbeställningar, hyra och delade räkningar</td></tr>
        <tr><td>Återanvändning</td><td>Skriv ut en gång och använd för varje betalning</td><td>Skapa en ny kod för varje belopp</td></tr>
    </tbody>
</table>
<p>Båda typerna kan innehålla ett transaktions-ID och ett överföringsmeddelande. Transaktions-ID:t läggs först i meddelandet, så det syns på ditt kontoutdrag och du kan matcha varje betalning med rätt order.</p>

<h2>Vad en VietQR-kod innehåller</h2>
<p>Koden innehåller text i EMVCo-formatet som banker använder över hela världen, med följande fält:</p>
<ul>
    <li>VietQR-schemats ID och bankens sexsiffriga bankidentifieringsnummer (BIN), till exempel <code>970436</code> för Vietcombank.</li>
    <li>Ditt kontonummer och tjänstekoden för en överföring till ett konto.</li>
    <li>Valutan (vietnamesiska dong) och landet (Vietnam).</li>
    <li>För en dynamisk kod, beloppet.</li>
    <li>Transaktions-ID i referensfältet och överföringsmeddelandet, om du lägger till dem.</li>
    <li>En kontrollsumma, så att bankappar kan se om koden är skadad eller har ändrats.</li>
</ul>

<h2>Tips</h2>
<ul>
    <li>Skanna alltid en ny kod med din egen bankapp först och kontrollera kontonamnet som visas.</li>
    <li>Använd kontonumret från din bankapp, inte ditt kortnummer.</li>
    <li>Håll överföringsmeddelanden korta och utan accenter. Accenter tas bort automatiskt.</li>
    <li>När du skriver ut en statisk kod för en disk bör den vara minst 3 cm bred och sitta plant och ren.</li>
</ul>
