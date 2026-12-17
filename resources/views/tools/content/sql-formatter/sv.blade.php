{{-- sql-formatter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatera SQL-frågor</h2>
<p>Klistra in en lång SQL-fråga på en rad från din kod, en ORM-logg eller en rapport över långsamma frågor, så får du ren SQL med en sats per rad. Läsbar SQL är lättare att granska, felsöka och klistra in i en pull request.</p>

<h2>Vad kan du göra med SQL-formateraren?</h2>
<ul>
    <li>Formatera för Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server eller Oracle PL/SQL.</li>
    <li>Skriv nyckelord med VERSALER eller gemener, eller behåll dem som de skrevs.</li>
    <li>Indrag med 2 mellanslag, 4 mellanslag eller tabbar.</li>
    <li>Formatera flera satser samtidigt, åtskilda av semikolon.</li>
</ul>

<h2>Så formaterar du SQL</h2>
<ol>
    <li>Klistra in din SQL i fönstret Indata, eller klicka på Öppna fil för att läsa in en <code>.sql</code>-fil.</li>
    <li>Välj dialekt för din databas, skiftläge för nyckelorden och indrag.</li>
    <li>Kopiera resultatet eller ladda ner det som en <code>.sql</code>-fil.</li>
</ol>

<h2>Bra att veta</h2>
<p>Formateraren ändrar bara blanksteg och skiftläge för nyckelord. Den kör aldrig din fråga och ansluter inte till någon databas, så den kan inte avgöra om tabeller eller kolumner finns.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
