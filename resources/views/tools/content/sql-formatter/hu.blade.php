{{-- sql-formatter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL-lekérdezések formázása</h2>
<p>Illessze be a kódjából, egy ORM-naplóból vagy egy lassú lekérdezésekről szóló jelentésből kapott, egysoros, hosszú lekérdezést, és tiszta SQL-t kap, záradékonként egy sorban. Az olvasható SQL könnyebben átnézhető, hibakereshető és bemásolható egy pull requestbe.</p>

<h2>Mire használhatja ezt az SQL formázót?</h2>
<ul>
    <li>Formázás Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server vagy Oracle PL/SQL szerint.</li>
    <li>Kulcsszavak írása NAGYBETŰVEL vagy kisbetűvel, vagy eredeti formájuk megtartása.</li>
    <li>Behúzás 2 szóközzel, 4 szóközzel vagy tabulátorral.</li>
    <li>Több pontosvesszővel elválasztott utasítás egyszerre történő formázása.</li>
</ul>

<h2>Hogyan formázhat SQL-t?</h2>
<ol>
    <li>Illessze be az SQL-kódot a Bemenet panelbe, vagy kattintson a Fájl megnyitása gombra egy <code>.sql</code> fájl betöltéséhez.</li>
    <li>Válassza ki az adatbázisa dialektusát, a kulcsszavak betűkiosztását és a behúzást.</li>
    <li>Másolja ki az eredményt, vagy töltse le <code>.sql</code> fájlként.</li>
</ol>

<h2>Jó tudni</h2>
<p>A formázó csak a szóközöket és a kulcsszavak betűkiosztását módosítja. Nem futtatja le a lekérdezést, és nem csatlakozik adatbázishoz, ezért nem tudja megállapítani, léteznek-e a táblák vagy oszlopok.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
