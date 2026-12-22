{{-- roi-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vyplatilo se to?</h2>
<p>Návratnost investice (ROI) ukazuje, kolik investice vydělala ve srovnání s tím, kolik stála. Zadejte, kolik jste vložili a kolik jste získali zpět, a zobrazí se zisk, ROI a násobek investice. Přidejte dobu držení a uvidíte anualizované ROI, díky kterému můžete porovnávat investice s různou délkou.</p>

<h2>Jak to používat</h2>
<ol>
    <li>Zadejte <strong>Investovanou částku</strong> včetně poplatků.</li>
    <li>Zadejte <strong>Získanou částku</strong>: prodejní cenu nebo aktuální hodnotu plus případné vyplacené výnosy.</li>
    <li>Volitelně zadejte <strong>Dobu držení (roky)</strong>.</li>
    <li>Přečtěte si výsledek. Aktualizuje se už během psaní.</li>
</ol>

<h2>Vzorce</h2>
<table>
    <thead>
        <tr><th>Výsledek</th><th>Vzorec</th></tr>
    </thead>
    <tbody>
        <tr><td>Zisk</td><td>získáno − investováno</td></tr>
        <tr><td>ROI</td><td>(získáno − investováno) ÷ investováno</td></tr>
        <tr><td>Anualizované ROI</td><td>(získáno ÷ investováno)<sup>1 ÷ roky</sup> − 1</td></tr>
        <tr><td>Násobek investice</td><td>získáno ÷ investováno</td></tr>
    </tbody>
</table>

<h2>Příklad výpočtu</h2>
<p>Investujete 10 000,00 a po 3 letech získáte zpět 15 000,00. Zisk je 5 000,00, tedy ROI 50 %, což je anualizovaně 14,47 % ročně.</p>
<x-calculator-example :tool="$tool" />

<h2>Proč na anualizovaném ROI záleží</h2>
<p>Výnos 50 % zní lépe než 30 %, ale ne když trval deset let místo dvou. Anualizované ROI převede obojí na stejnou roční škálu: 50 % za 10 let je zhruba 4,1 % ročně, zatímco 30 % za 2 roky je zhruba 14 % ročně.</p>
