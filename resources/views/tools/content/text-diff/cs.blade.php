{{-- text-diff page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zjistěte, co se mezi dvěma texty změnilo</h2>
<p>Porovnejte dvě verze smlouvy, článku, seznamu nebo kusu kódu. Přidané a odebrané řádky jsou barevně označené a přesná slova, která se změnila, jsou zvýrazněná.</p>

<h2>Jak porovnat dva texty</h2>
<ol>
    <li>Vložte první verzi do pole <strong>Původní text</strong>.</li>
    <li>Vložte druhou verzi do pole <strong>Změněný text</strong>.</li>
    <li>Zapněte <strong>Ignorovat velikost písmen</strong> nebo <strong>Ignorovat mezery</strong>, aby se skryly drobné rozdíly.</li>
    <li>Přečtěte si výsledek nebo si ho stáhněte jako soubor .diff.</li>
</ol>

<h2>Jak číst výsledek</h2>
<table>
    <thead>
        <tr><th>Znak</th><th>Význam</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Řádek je pouze v původním textu</td></tr>
        <tr><td><code>+</code></td><td>Řádek je pouze ve změněném textu</td></tr>
        <tr><td>Bez znaku</td><td>Řádek je v obou textech</td></tr>
    </tbody>
</table>
<p>Upravený řádek se zobrazí dvakrát: jednou jako odebraný a jednou jako přidaný. Čísla vlevo jsou čísla jeho řádků v jednotlivých textech.</p>
