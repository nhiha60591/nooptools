{{-- data-converter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod mezi JSON, YAML, XML a CSV</h2>
<p>Přenášejte data mezi formáty bez psaní skriptu. Odpověď JSON z API převeďte na YAML pro konfigurační soubor, export CSV na JSON pro vaši aplikaci nebo XML feed na JSON, se kterým můžete dál pracovat.</p>

<h2>Co s tímto převodníkem můžete dělat?</h2>
<ul>
    <li>Převádět libovolným směrem mezi JSON, YAML, XML a CSV.</li>
    <li>Kliknutím na Prohodit přeměníte výstup zpět na vstup a obrátíte směr převodu.</li>
    <li>Čísla a hodnoty true/false z CSV a XML se v JSON a YAML objeví jako skutečná čísla a logické hodnoty.</li>
    <li>Pokud je soubor CSV chybný, zobrazí se jasná chybová hláška s číslem řádku.</li>
    <li>Stáhněte výsledek s příslušnou příponou.</li>
</ul>

<h2>Jak data převést</h2>
<ol>
    <li>Vložte data do panelu Vstup, nebo klikněte na Otevřít soubor.</li>
    <li>Zvolte formát Z a formát Do.</li>
    <li>Zkopírujte výsledek nebo jej stáhněte.</li>
</ol>

<h2>Který formát zvolit?</h2>
<table>
    <thead><tr><th>Formát</th><th>Nejvhodnější pro</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API a webové aplikace</td></tr>
        <tr><td>YAML</td><td>Konfigurační soubory, které lidé upravují, například Docker Compose, Kubernetes a CI pipeline</td></tr>
        <tr><td>XML</td><td>Starší API, feedy a dokumenty s atributy</td></tr>
        <tr><td>CSV</td><td>Tabulky pro tabulkové procesory, například Excel a Google Sheets</td></tr>
    </tbody>
</table>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
