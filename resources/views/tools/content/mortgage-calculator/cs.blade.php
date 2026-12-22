{{-- mortgage-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vaše celková měsíční platba za bydlení</h2>
<p>Splátka hypotéky není jen samotný úvěr. Zadejte cenu nemovitosti, vlastní zdroje, úrokovou sazbu a dobu splácení, přidejte daň z nemovitosti, pojištění nemovitosti a poplatky společenství vlastníků a zjistíte, kolik skutečně zaplatíte každý měsíc.</p>

<h2>Jak kalkulačku použít</h2>
<ol>
    <li>Zadejte <strong>Cena nemovitosti</strong> a své <strong>Vlastní zdroje</strong> jako procento z ní.</li>
    <li>Zadejte <strong>Roční úroková sazba</strong> a <strong>Doba splácení (roky)</strong>.</li>
    <li>Zadejte roční <strong>Daň z nemovitosti za rok</strong> a <strong>Pojištění nemovitosti za rok</strong> a případné měsíční <strong>Poplatky společenství vlastníků za měsíc</strong>. Pokud necháte 0, uvidíte pouze jistinu a úrok.</li>
    <li>Přečtěte si výsledek. Přepočítává se průběžně, jak píšete.</li>
</ol>

<h2>Vzorec</h2>
<table>
    <thead>
        <tr><th>Výsledek</th><th>Vzorec</th></tr>
    </thead>
    <tbody>
        <tr><td>Výše úvěru (P)</td><td>cena nemovitosti − vlastní zdroje</td></tr>
        <tr><td>Jistina a úrok</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Měsíční splátka</td><td>jistina a úrok + (daň z nemovitosti + pojištění) ÷ 12 + poplatky společenství vlastníků</td></tr>
        <tr><td>Úroky celkem</td><td>jistina a úrok × n − P</td></tr>
    </tbody>
</table>
<p>r je měsíční úroková sazba (roční sazba ÷ 12) a n počet měsíčních splátek (roky × 12).</p>

<h2>Příklad výpočtu</h2>
<p>Nemovitost za 400 000,00 s 20% vlastními zdroji znamená úvěr 320 000,00. Při sazbě 6,5 % a době splácení 30 let činí jistina a úrok 2 022,62 měsíčně. Při dani z nemovitosti 4 800,00 a pojištění 1 500,00 ročně je celková měsíční splátka 2 547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Než o hypotéku požádáte</h2>
<ul>
    <li><strong>Pojištění hypotéky (PMI).</strong> Při vlastních zdrojích pod 20 % banky často přidávají soukromé pojištění hypotéky (PMI). Jeho roční cenu přičtěte do pole pro pojištění.</li>
    <li><strong>Náklady na uzavření úvěru.</strong> Poplatky při podpisu bývají zpravidla 2–5 % úvěru a nejsou součástí měsíční splátky.</li>
    <li><strong>Doba splácení.</strong> Úvěr na 15 let má vyšší splátku než úvěr na 30 let, ale celkově výrazně méně úroků.</li>
</ul>
