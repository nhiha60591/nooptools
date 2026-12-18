{{-- vietnam-bank-qr-generator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Přijímejte platby bankovním převodem pomocí QR kódu</h2>
<p>Banky ve Vietnamu používají pro převody jeden společný standard QR kódů, který spravuje NAPAS, národní platební síť. Plátce váš kód naskenuje ve své bankovní aplikaci, uvidí předvyplněnou banku, účet i jméno a převod potvrdí. Nehrozí překlepy a za samotný QR kód neplatíte žádné poplatky.</p>
<p>Tento nástroj vytváří QR kódy pro bankovní převody přímo ve vašem prohlížeči. Číslo účtu ani částky se nikdy neodesílají na naše servery a kódy nevypršejí.</p>

<h2>Jak na to</h2>
<ol>
    <li>Vyberte svou <strong>banku</strong> a zadejte <strong>číslo účtu</strong>.</li>
    <li>Zvolte <strong>typ</strong>: <strong>Statický</strong>, aby částku zadal plátce, nebo <strong>Dynamický</strong>, aby kód obsahoval částku.</li>
    <li>U dynamického kódu zadejte <strong>částku (VND)</strong>.</li>
    <li>Volitelně přidejte <strong>ID transakce</strong>, například číslo objednávky nebo faktury, a <strong>poznámku k převodu</strong>.</li>
    <li>Vyberte styl <strong>teček</strong> a <strong>rohů</strong>, <strong>barvu</strong> a <strong>formát</strong> obrázku.</li>
    <li>Klikněte na <strong>Stáhnout</strong> a před sdílením kód naskenujte vlastní bankovní aplikací a zkontrolujte údaje.</li>
</ol>

<h2>Statický, nebo dynamický?</h2>
<table>
    <thead>
        <tr><th></th><th>Statický</th><th>Dynamický</th></tr>
    </thead>
    <tbody>
        <tr><td>Obsahuje</td><td>Banku a číslo účtu</td><td>Banku, číslo účtu a částku</td></tr>
        <tr><td>Částka</td><td>Zadává ji plátce</td><td>Vyplní se plátci automaticky</td></tr>
        <tr><td>Vhodné pro</td><td>Cedulku na pultu obchodu, stánek nebo pokladničku na spropitné</td><td>Faktury, online objednávky, nájem a společné účty</td></tr>
        <tr><td>Opakované použití</td><td>Jednou vytisknete, použijete pro každou platbu</td><td>Pro každou částku vytvořte nový kód</td></tr>
    </tbody>
</table>
<p>Oba typy mohou obsahovat ID transakce a poznámku k převodu. ID transakce se přidá na začátek poznámky, takže se zobrazí ve výpisu z účtu a každou platbu snadno spárujete s objednávkou.</p>

<h2>Co obsahuje QR kód pro bankovní převod</h2>
<p>Kód obsahuje text ve formátu EMVCo, který banky používají po celém světě, s těmito poli:</p>
<ul>
    <li>ID schématu NAPAS a šestimístný identifikační kód banky (BIN), například <code>970436</code> pro Vietcombank.</li>
    <li>Vaše číslo účtu a kód služby pro převod na účet.</li>
    <li>Měnu (vietnamský dong) a zemi (Vietnam).</li>
    <li>U dynamického kódu částku.</li>
    <li>Pokud je zadáte, ID transakce v poli reference a poznámku k převodu.</li>
    <li>Kontrolní součet, podle kterého bankovní aplikace poznají, že byl kód poškozen nebo změněn.</li>
</ul>

<h2>Tipy</h2>
<ul>
    <li>Nový kód vždy nejprve naskenujte vlastní bankovní aplikací a zkontrolujte zobrazené jméno majitele účtu.</li>
    <li>Použijte číslo účtu z bankovní aplikace, ne číslo karty.</li>
    <li>Poznámky k převodu pište krátce a bez diakritiky. Diakritika se odstraní automaticky.</li>
    <li>Pokud tisknete statický kód na pult, udělejte ho alespoň 3 cm široký a dbejte, aby byl rovný a čistý.</li>
</ul>
