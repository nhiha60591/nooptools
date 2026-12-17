{{-- json-formatter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formátování, validace a minifikace JSONu</h2>
<p>Vložte JSON z odpovědi API, řádek z logu nebo konfigurační soubor a dostanete ho zpět odsazený a snadno čitelný. Formátovač zároveň kontroluje, že je JSON platný, a řekne vám, kde se láme.</p>

<h2>Co s tímto formátovačem JSONu můžete dělat?</h2>
<ul>
    <li>Formátovat JSON s odsazením 2 mezerami, 4 mezerami nebo tabulátory.</li>
    <li>Minifikovat JSON na jeden řádek a ušetřit místo v požadavcích i úložišti.</li>
    <li>Řadit klíče objektů abecedně, což usnadní porovnání dvou dokumentů.</li>
    <li>Rychle najít syntaktické chyby: zpráva udává řádek a sloupec problému.</li>
    <li>Otevřít soubor <code>.json</code> z počítače a stáhnout výsledek.</li>
</ul>

<h2>Jak formátovat JSON</h2>
<ol>
    <li>Vložte JSON do panelu Vstup, nebo klikněte na Otevřít soubor.</li>
    <li>Zvolte Formátovat nebo Minifikovat a požadované odsazení.</li>
    <li>Zapněte Řadit klíče, pokud chcete klíče v abecedním pořadí.</li>
    <li>Zkopírujte výsledek, nebo ho stáhněte jako soubor <code>.json</code>.</li>
</ol>

<h2>Běžné chyby v JSONu</h2>
<table>
    <thead><tr><th>Chyba</th><th>Oprava</th></tr></thead>
    <tbody>
        <tr><td>Čárka na konci: <code>[1, 2,]</code></td><td>Odstraňte čárku za poslední položkou.</td></tr>
        <tr><td>Jednoduché uvozovky: <code>{'a': 1}</code></td><td>Pro klíče a řetězce používejte dvojité uvozovky.</td></tr>
        <tr><td>Klíče bez uvozovek: <code>{a: 1}</code></td><td>Každý klíč dejte do dvojitých uvozovek.</td></tr>
        <tr><td>Komentáře: <code>// poznámka</code></td><td>Odstraňte je. JSON komentáře nepovoluje.</td></tr>
    </tbody>
</table>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
