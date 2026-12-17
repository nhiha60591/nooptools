{{-- timestamp-converter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod Unix timestampů a dat</h2>
<p>Unix timestamp počítá sekundy od 1. ledna 1970 v 00:00 UTC. Logy, databáze a API ho používají, protože je krátký a nemá časové pásmo. Tento nástroj převede timestamp na čitelné datum a datum zpět na timestamp.</p>

<h2>Co s tímto převodníkem můžete dělat?</h2>
<ul>
    <li>Vložte Unixové sekundy, Unix milisekundy nebo datum, například <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Najednou uvidíte čas v sekundách, milisekundách, ISO 8601, UTC i ve vašem časovém pásmu.</li>
    <li>Zjistíte, jak dávno se daný okamžik stal nebo jak daleko je v budoucnosti.</li>
</ul>

<h2>Jak převést timestamp</h2>
<ol>
    <li>Vložte timestamp nebo datum do panelu Vstup. Kliknutím na Ukázka vyzkoušíte příklad.</li>
    <li>V panelu Výstup si přečtěte každý formát a zkopírujte ten, který potřebujete.</li>
</ol>

<h2>Formáty timestampů</h2>
<table>
    <thead><tr><th>Formát</th><th>Příklad</th><th>Používá</th></tr></thead>
    <tbody>
        <tr><td>Unixové sekundy (10 číslic)</td><td><code>1767225600</code></td><td>Většina databází, PHP, Python, JWT</td></tr>
        <tr><td>Unix milisekundy (13 číslic)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API</td></tr>
    </tbody>
</table>
