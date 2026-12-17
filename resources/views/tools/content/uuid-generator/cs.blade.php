{{-- uuid-generator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generování UUID a ULID</h2>
<p>Vytvářejte jedinečné identifikátory pro řádky databáze, zdroje API, soubory a testovací data. Najednou můžete vygenerovat až 500 hodnot a zkopírovat je jako seznam, každou na samostatný řádek.</p>

<h2>Co s tímto generátorem můžete dělat?</h2>
<ul>
    <li>Generovat náhodné hodnoty UUID v4, časově seřaditelné hodnoty UUID v7 nebo ULID.</li>
    <li>Vytvořit najednou 1 až 500 identifikátorů, malými nebo velkými písmeny.</li>
    <li>Získávat identifikátory z bezpečného generátoru náhodných čísel ve vašem prohlížeči.</li>
</ul>

<h2>Jak generovat UUID</h2>
<ol>
    <li>Zvolte typ a počet hodnot, které potřebujete.</li>
    <li>Klikněte na Generovat a vytvořte novou dávku.</li>
    <li>Zkopírujte seznam nebo jej stáhněte jako textový soubor.</li>
</ol>

<h2>UUID v4, UUID v7 nebo ULID?</h2>
<table>
    <thead><tr><th>Typ</th><th>Příklad</th><th>Nejvhodnější pro</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Obecné použití, pokud na pořadí nezáleží</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Primární klíče databází: nové identifikátory se řadí za starší, což udržuje indexy rychlé</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Krátké, seřaditelné identifikátory, které se snadno čtou a používají v URL</td></tr>
    </tbody>
</table>
