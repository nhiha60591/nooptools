{{-- sql-formatter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL-query's opmaken</h2>
<p>Plak een lange query van één regel uit je code, een ORM-log of een rapport over trage queries en krijg schone SQL met één clausule per regel. Leesbare SQL is makkelijker na te kijken, te debuggen en in een pull request te plakken.</p>

<h2>Wat kun je met deze SQL-formatter doen?</h2>
<ul>
    <li>Opmaken voor Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server of Oracle PL/SQL.</li>
    <li>Trefwoorden in HOOFDLETTERS of kleine letters schrijven, of laten staan zoals ingetypt.</li>
    <li>Inspringen met 2 spaties, 4 spaties of tabs.</li>
    <li>Meerdere statements tegelijk opmaken, gescheiden door puntkomma's.</li>
</ul>

<h2>SQL opmaken</h2>
<ol>
    <li>Plak je SQL in het invoerpaneel, of klik op Bestand openen om een <code>.sql</code>-bestand te laden.</li>
    <li>Kies het dialect van je database, de hoofdlettergeving van trefwoorden en de inspringing.</li>
    <li>Kopieer het resultaat of download het als <code>.sql</code>-bestand.</li>
</ol>

<h2>Goed om te weten</h2>
<p>De formatter past alleen witruimte en de hoofdlettergeving van trefwoorden aan. Hij voert je query nooit uit en maakt geen verbinding met een database, dus hij kan niet controleren of tabellen of kolommen bestaan.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
