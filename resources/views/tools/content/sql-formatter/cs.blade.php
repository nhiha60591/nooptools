{{-- sql-formatter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formátování SQL dotazů</h2>
<p>Vložte dlouhý dotaz na jednom řádku z vašeho kódu, logu ORM nebo hlášení o pomalém dotazu a získejte přehledné SQL s jednou klauzulí na řádek. Čitelné SQL se snáze kontroluje, ladí a vkládá do pull requestu.</p>

<h2>Co s tímto formátovačem SQL můžete dělat?</h2>
<ul>
    <li>Formátovat pro standardní SQL, MySQL, PostgreSQL, SQLite, SQL Server nebo Oracle PL/SQL.</li>
    <li>Psát klíčová slova VELKÝMI nebo malými písmeny, nebo je ponechat tak, jak byla napsána.</li>
    <li>Odsazovat 2 mezerami, 4 mezerami nebo tabulátory.</li>
    <li>Formátovat více příkazů najednou, oddělených středníky.</li>
</ul>

<h2>Jak formátovat SQL</h2>
<ol>
    <li>Vložte SQL do panelu Vstup, nebo klikněte na Otevřít soubor a nahrajte soubor <code>.sql</code>.</li>
    <li>Vyberte dialekt vaší databáze, velikost písmen klíčových slov a odsazení.</li>
    <li>Zkopírujte výsledek nebo jej stáhněte jako soubor <code>.sql</code>.</li>
</ol>

<h2>Dobré vědět</h2>
<p>Formátovač mění pouze bílé znaky a velikost písmen klíčových slov. Váš dotaz nikdy nespouští a nepřipojuje se k žádné databázi, takže nemůže ověřit, zda tabulky nebo sloupce existují.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
