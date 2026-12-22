{{-- savings-goal-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Proměňte cíl v měsíční plán</h2>
<p>Ať už jde o akontaci na dům, auto nebo rezervu na nečekané výdaje, zadejte, kolik potřebujete, kolik už máte našetřeno, úrokovou sazbu a kdy peníze potřebujete. Uvidíte, kolik musíte každý měsíc odkládat, abyste cíle dosáhli.</p>

<h2>Jak kalkulačku používat</h2>
<ol>
    <li>Zadejte svůj <strong>Spořicí cíl</strong> a <strong>Současné úspory</strong>.</li>
    <li>Zadejte <strong>Roční úroková sazba</strong>, kterou vaše úspory vydělávají. Pro hotovost zadejte 0 %.</li>
    <li>Zadejte <strong>Počet let k dosažení cíle</strong>.</li>
    <li>Přečtěte si měsíční vklad. Aktualizuje se během psaní.</li>
</ol>

<h2>Vzorec</h2>
<table>
    <thead>
        <tr><th>Výsledek</th><th>Vzorec</th></tr>
    </thead>
    <tbody>
        <tr><td>Měsíční růst (g)</td><td>1 + sazba ÷ 12</td></tr>
        <tr><td>Stále potřeba</td><td>cíl − současné úspory × g<sup>n</sup></td></tr>
        <tr><td>Měsíční vklad</td><td>stále potřeba × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n je počet měsíců. Bez úroku je měsíční vklad jednoduše to, co ještě potřebujete ÷ n.</p>

<h2>Příklad výpočtu</h2>
<p>Abyste za 5 let dosáhli 50 000,00 s 5 000,00 už našetřenými při úrokové sazbě 4 %, musíte měsíčně vkládat 662,08. Vložíte celkem 39 724,61 a úrok přidá 5 275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Jak u spoření vydržet</h2>
<ul>
    <li><strong>Zautomatizujte to.</strong> Nastavte si trvalý příkaz na den výplaty, aby byly peníze našetřeny dřív, než je stihnete utratit.</li>
    <li><strong>Dejte si víc času.</strong> Jeden rok navíc sníží měsíční vklad a nechá úrok udělat větší část práce.</li>
    <li><strong>Zkontrolujte to znovu.</strong> Když se změní vaše sazba nebo úspory, zadejte nová čísla, ať plán zůstane na správné cestě.</li>
</ul>
