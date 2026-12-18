{{-- profit-margin-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marže, přirážka a cena na jednom místě</h2>
<p>Zadejte, kolik vás položka stojí a za kolik ji prodáváte, a uvidíte svůj zisk, marži a přirážku. Nebo vyjděte z cílové marže či přirážky a zjistěte správnou cenu.</p>

<h2>Jak to používat</h2>
<ol>
    <li>V části <strong>Nastavení</strong> vyberte <strong>Režim</strong>.</li>
    <li>Zadejte <strong>Náklady</strong> na položku.</li>
    <li>Podle zvoleného režimu zadejte <strong>Prodejní cenu</strong>, <strong>Cílovou marži</strong> nebo <strong>Cílovou přirážku</strong>.</li>
    <li>Přečtěte si výsledek. Aktualizuje se během psaní.</li>
</ol>

<h2>Vzorce</h2>
<table>
    <thead>
        <tr><th>Výsledek</th><th>Vzorec</th></tr>
    </thead>
    <tbody>
        <tr><td>Zisk</td><td>cena − náklady</td></tr>
        <tr><td>Marže</td><td>(cena − náklady) ÷ cena</td></tr>
        <tr><td>Přirážka</td><td>(cena − náklady) ÷ náklady</td></tr>
        <tr><td>Cena z marže</td><td>náklady ÷ (1 − marže)</td></tr>
        <tr><td>Cena z přirážky</td><td>náklady × (1 + přirážka)</td></tr>
    </tbody>
</table>

<h2>Příklad výpočtu</h2>
<p>Položka stojí 40,00 a prodává se za 100,00. Zisk je 60,00, tedy marže 60 % a přirážka 150 %.</p>
<x-calculator-example :tool="$tool" />

<h2>Marže, nebo přirážka?</h2>
<p>Při stejné ceně je marže vždy nižší než přirážka. Přirážka 50 % odpovídá marži pouhých 33,33 %, proto si ověřte, kterou z nich cílová cena myslí.</p>
