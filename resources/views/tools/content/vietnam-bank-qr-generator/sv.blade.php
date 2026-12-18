{{-- vietnam-bank-qr-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ta emot betalning via banköverföring med en QR-kod</h2>
<p>Bankerna i Vietnam använder en gemensam QR-standard för överföringar, som drivs av NAPAS, det nationella betalningsnätverket. Betalaren skannar din kod i sin bankapp, ser att din bank, ditt konto och ditt namn redan är ifyllda och bekräftar överföringen. Inga skrivfel och inga avgifter för själva QR-koden.</p>
<p>Det här verktyget skapar QR-koder för banköverföring direkt i webbläsaren. Ditt kontonummer och dina belopp skickas aldrig till våra servrar, och koderna slutar aldrig gälla.</p>

<h2>Så här använder du det</h2>
<ol>
    <li>Välj din <strong>Bank</strong> och ange ditt <strong>Kontonummer</strong>.</li>
    <li>Välj <strong>Typ</strong>: <strong>Statisk</strong> så att betalaren anger beloppet, eller <strong>Dynamisk</strong> för att inkludera beloppet.</li>
    <li>För en dynamisk kod anger du <strong>Belopp (VND)</strong>.</li>
    <li>Du kan också lägga till ett <strong>Transaktions-ID</strong>, till exempel ett order- eller fakturanummer, och ett <strong>Överföringsmeddelande</strong>.</li>
    <li>Välj stil för <strong>Punkter</strong> och <strong>Hörn</strong>, <strong>Färg</strong> och bildens <strong>Format</strong>.</li>
    <li>Klicka på <strong>Ladda ned</strong> och skanna sedan koden med din egen bankapp för att kontrollera uppgifterna innan du delar den.</li>
</ol>

<h2>Statisk eller dynamisk?</h2>
<table>
    <thead>
        <tr><th></th><th>Statisk</th><th>Dynamisk</th></tr>
    </thead>
    <tbody>
        <tr><td>Innehåller</td><td>Bank och kontonummer</td><td>Bank, kontonummer och belopp</td></tr>
        <tr><td>Belopp</td><td>Betalaren skriver in det</td><td>Ifyllt åt betalaren</td></tr>
        <tr><td>Passar bäst för</td><td>En skylt vid kassan, en marknadsstånd eller en dricksburk</td><td>Fakturor, nätbeställningar, hyra och delade räkningar</td></tr>
        <tr><td>Återanvändning</td><td>Skriv ut en gång och använd för varje betalning</td><td>Skapa en ny kod för varje belopp</td></tr>
    </tbody>
</table>
<p>Båda typerna kan innehålla ett transaktions-ID och ett överföringsmeddelande. Transaktions-ID:t läggs först i meddelandet, så att det syns på ditt kontoutdrag och du kan para ihop varje betalning med rätt order.</p>

<h2>Vad en QR-kod för banköverföring innehåller</h2>
<p>Koden innehåller text i EMVCo-formatet som banker använder över hela världen, med följande fält:</p>
<ul>
    <li>NAPAS-schemats ID och bankens sexsiffriga bankidentifieringsnummer (BIN), till exempel <code>970436</code> för Vietcombank.</li>
    <li>Ditt kontonummer och tjänstekoden för en överföring till ett konto.</li>
    <li>Valutan (vietnamesisk dong) och landet (Vietnam).</li>
    <li>Beloppet, för en dynamisk kod.</li>
    <li>Transaktions-ID i referensfältet och överföringsmeddelandet, om du lägger till dem.</li>
    <li>En kontrollsumma, så att bankappar kan se om koden har skadats eller ändrats.</li>
</ul>

<h2>Tips</h2>
<ul>
    <li>Skanna alltid en ny kod med din egen bankapp först och kontrollera kontonamnet som visas.</li>
    <li>Använd kontonumret från din bankapp, inte ditt kortnummer.</li>
    <li>Håll överföringsmeddelanden korta och utan accenter. Accenter tas bort automatiskt.</li>
    <li>När du skriver ut en statisk kod till en kassadisk bör den vara minst 3 cm bred och hållas plan och ren.</li>
</ul>
