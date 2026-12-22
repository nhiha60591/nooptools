{{-- loan-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kolik půjčka skutečně stojí</h2>
<p>Zadejte, kolik si půjčujete, roční úrokovou sazbu a za jak dlouho chcete půjčku splatit. Uvidíte měsíční splátku, celkový úrok, celkovou zaplacenou částku i to, kdy půjčka skončí. Přidejte mimořádnou měsíční splátku a zjistěte, o kolik dříve budete hotovi a kolik ušetříte na úrocích.</p>

<h2>Jak kalkulačku používat</h2>
<ol>
    <li>Zadejte <strong>Výši půjčky</strong>.</li>
    <li>Zadejte <strong>Roční úrokovou sazbu</strong> z nabídky své půjčky.</li>
    <li>V části <strong>Nastavení</strong> zvolte, zda se doba splácení zadává v letech, nebo v měsících, a poté zadejte <strong>Dobu splácení</strong>.</li>
    <li>Volitelně zadejte <strong>Mimořádnou měsíční splátku</strong>.</li>
    <li>Přečtěte si výsledek. Aktualizuje se během psaní.</li>
</ol>

<h2>Vzorec</h2>
<table>
    <thead>
        <tr><th>Výsledek</th><th>Vzorec</th></tr>
    </thead>
    <tbody>
        <tr><td>Měsíční sazba (r)</td><td>roční sazba ÷ 12</td></tr>
        <tr><td>Měsíční splátka</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Celkem zaplaceno</td><td>měsíční splátka × n</td></tr>
        <tr><td>Celkový úrok</td><td>celkem zaplaceno − P</td></tr>
    </tbody>
</table>
<p>P je výše půjčky a n počet měsíčních splátek. U mimořádných splátek se půjčka splácí měsíc po měsíci: úrok za každý měsíc se počítá ze zbývajícího dluhu a zbytek splátky dluh snižuje.</p>

<h2>Příklad výpočtu</h2>
<p>Půjčka 20 000,00 s úrokem 6,5 % ročně na 5 let má měsíční splátku 391,32. Za 60 splátek zaplatíte 23 479,38, z toho 3 479,38 tvoří úrok.</p>
<x-calculator-example :tool="$tool" />

<h2>Jak zaplatit méně na úrocích</h2>
<ul>
    <li><strong>Plaťte každý měsíc navíc.</strong> V uvedeném příkladu mimořádných 100,00 měsíčně zkrátí splácení o 13 měsíců a ušetří 823,87 na úrocích.</li>
    <li><strong>Zvolte kratší dobu splácení.</strong> Měsíční splátka je vyšší, ale úrok má méně času narůstat.</li>
    <li><strong>Porovnávejte sazby.</strong> I půl procentního bodu udělá u vysoké nebo dlouhé půjčky znatelný rozdíl.</li>
</ul>
<p>Ověřte si u věřitele, že se mimořádné splátky započítávají na jistinu a že se neplatí poplatek za předčasné splacení.</p>
