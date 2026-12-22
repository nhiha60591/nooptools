{{-- compound-interest-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sledujte, jak vaše peníze rostou</h2>
<p>Zadejte počáteční částku, kolik měsíčně přidáváte, úrokovou sazbu a na kolik let budete spořit. Uvidíte konečný zůstatek, kolik z něj tvoří úroky a efektivní roční sazbu pro zvolené připisování úroků.</p>

<h2>Jak kalkulačku používat</h2>
<ol>
    <li>Zadejte <strong>Počáteční částku</strong> a <strong>Měsíční vklad</strong>.</li>
    <li>Zadejte <strong>Roční úrokovou sazbu</strong> a počet let v poli <strong>Roky</strong>.</li>
    <li>V části <strong>Nastavení</strong> vyberte, jak často se úroky připisují.</li>
    <li>Přečtěte si výsledek. Aktualizuje se během psaní.</li>
</ol>

<h2>Vzorec</h2>
<table>
    <thead>
        <tr><th>Výsledek</th><th>Vzorec</th></tr>
    </thead>
    <tbody>
        <tr><td>Měsíční růst (g)</td><td>(1 + sazba ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Konečný zůstatek</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Efektivní roční sazba</td><td>(1 + sazba ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Získané úroky</td><td>konečný zůstatek − P − C × n</td></tr>
    </tbody>
</table>
<p>P je počáteční částka, C měsíční vklad, n počet měsíců a k počet připsání úroků za rok (1, 4, 12 nebo 365).</p>

<h2>Příklad výpočtu</h2>
<p>Pokud začnete s 10 000,00, každý měsíc přidáte 200,00 a úrok je 7 % připisovaný měsíčně, budete mít za 10 let 54 713,58. Vložili jste 34 000,00, takže 20 713,58 tvoří úroky.</p>
<x-calculator-example :tool="$tool" />

<h2>Čas odvede nejvíc práce</h2>
<p>Úroky vydělávají další úroky, takže růst se s časem zrychluje. U výše uvedených čísel dvacet let místo deseti výsledek více než zdvojnásobí, přestože přidáte jen o 24 000,00 víc. Brzký začátek je důležitější než četnost připisování úroků.</p>
