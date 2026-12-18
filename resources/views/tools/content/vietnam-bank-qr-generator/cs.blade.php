{{-- vietnam-bank-qr-generator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Přijímejte platby bankovním převodem pomocí QR kódu</h2>
<p>VietQR je národní standard QR kódů pro bankovní převody ve Vietnamu, který spravuje NAPAS. Plátce váš kód naskenuje ve své bankovní aplikaci, uvidí vyplněnou vaši banku, účet i jméno a převod potvrdí. Žádné překlepy a za QR kód se neplatí žádné poplatky.</p>
<p>Tento nástroj vytváří kódy VietQR přímo ve vašem prohlížeči. Číslo účtu ani částky se nikdy neposílají na naše servery a kódy nevyprší.</p>

<h2>Jak to použít</h2>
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
        <tr><td>Částka</td><td>Zadá ji plátce</td><td>Vyplní se plátci automaticky</td></tr>
        <tr><td>Nejlepší pro</td><td>Cedulku na pultu obchodu, stánek nebo pokladničku na spropitné</td><td>Faktury, online objednávky, nájem a sdílené účty</td></tr>
        <tr><td>Opakované použití</td><td>Jednou vytisknout a používat pro každou platbu</td><td>Pro každou částku vytvořit nový kód</td></tr>
    </tbody>
</table>
<p>Oba typy mohou obsahovat ID transakce i poznámku k převodu. ID transakce se přidá na začátek poznámky, takže se zobrazí ve výpisu z účtu a každou platbu snadno spárujete s objednávkou.</p>

<h2>Co je uvnitř kódu VietQR</h2>
<p>Kód obsahuje text ve formátu EMVCo, který banky používají po celém světě, a to s těmito poli:</p>
<ul>
    <li>ID schématu VietQR a 6místné identifikační číslo banky (BIN), například <code>970436</code> pro Vietcombank.</li>
    <li>Číslo vašeho účtu a kód služby pro převod na účet.</li>
    <li>Měnu (vietnamský dong) a zemi (Vietnam).</li>
    <li>U dynamického kódu částku.</li>
    <li>Pokud je zadáte, ID transakce v poli reference a poznámku k převodu.</li>
    <li>Kontrolní součet, díky kterému bankovní aplikace poznají, že byl kód poškozen nebo změněn.</li>
</ul>

<h2>Tipy</h2>
<ul>
    <li>Nový kód vždy nejdřív naskenujte vlastní bankovní aplikací a zkontrolujte zobrazené jméno majitele účtu.</li>
    <li>Použijte číslo účtu z bankovní aplikace, ne číslo karty.</li>
    <li>Poznámky k převodu pište krátké a bez diakritiky. Diakritika se odstraní automaticky.</li>
    <li>Když tisknete statický kód na pult, udělejte ho široký alespoň 3 cm a dbejte, aby byl rovný a čistý.</li>
</ul>
