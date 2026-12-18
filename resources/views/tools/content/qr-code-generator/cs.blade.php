{{-- qr-code-generator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vytvořte QR kód z libovolného textu</h2>
<p>QR kód je čtvercový čárový kód, který umí přečíst fotoaparát v telefonu. Po naskenování se otevře web, připojíte se k síti Wi-Fi, uložíte kontakt nebo se zobrazí zpráva. Zadejte nebo vložte obsah a QR kód se okamžitě zobrazí, připravený ke stažení.</p>
<p>Kódy jsou statické: váš obsah je uložen přímo ve vzoru. Nikdy nevyprší, nemají žádný limit skenování a neposílají lidi přes sledovací odkaz. Vše se vytváří ve vašem prohlížeči, takže nic, co zadáte, se neodesílá na naše servery.</p>

<h2>Jak to používat</h2>
<ol>
    <li>Vložte vlevo odkaz nebo napište text. Pro Wi-Fi, kontakty a další použijte jeden z formátů níže.</li>
    <li>Zvolte <strong>SVG</strong> pro tisk a grafické programy, nebo <strong>PNG</strong> pro dokumenty, chaty a webové stránky.</li>
    <li>Nastavte <strong>Velikost (px)</strong> a <strong>Okraj</strong> kolem kódu.</li>
    <li>Upravte vzhled: vyberte tvary <strong>Body</strong>, <strong>Rohy</strong> a <strong>Body v rozích</strong>, zvolte <strong>Barvu</strong> a <strong>Pozadí</strong> a podle potřeby přidejte své <strong>Logo</strong>.</li>
    <li>Kliknutím na <strong>Stáhnout</strong> obrázek uložíte, tlačítkem <strong>Kopírovat</strong> zkopírujete kód SVG nebo datovou adresu URL obrázku PNG.</li>
    <li>Před tiskem nebo sdílením kód vyzkoušejte naskenovat telefonem.</li>
</ol>

<h2>Co všechno může QR kód obsahovat</h2>
<p>Telefony tyto formáty rozpoznají a nabídnou odpovídající akci, například připojení k síti nebo vytočení čísla.</p>
<table>
    <thead>
        <tr><th>Typ</th><th>Text k zadání</th></tr>
    </thead>
    <tbody>
        <tr><td>Web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Síť Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefonní hovor</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Poloha</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Vizitka</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Prostý text</td><td>Libovolný text v jakémkoli jazyce</td></tr>
    </tbody>
</table>
<p>Pro Wi-Fi použijte <code>T:WPA</code> pro sítě WPA a WPA2, <code>T:WEP</code> pro starší sítě nebo <code>T:nopass</code> pro otevřenou síť. Před každý znak <code>;</code>, <code>,</code>, <code>:</code> nebo <code>\</code> v názvu sítě či heslu vložte zpětné lomítko.</p>

<h2>Upravte vzhled QR kódu</h2>
<table>
    <thead>
        <tr><th>Možnost</th><th>Na výběr</th></tr>
    </thead>
    <tbody>
        <tr><td>Body</td><td>Čtvercové, Zaoblené (sousední body se spojí do hladkých tvarů) nebo Tečky (kulaté body)</td></tr>
        <tr><td>Rohy</td><td>Čtvercové, Zaoblené nebo Kruh pro tři velké čtverce v rozích</td></tr>
        <tr><td>Body v rozích</td><td>Čtvercové, Zaoblené nebo Kruh pro bod uvnitř každého rohového čtverce</td></tr>
        <tr><td>Průhledné pozadí</td><td>Nechá pozadí prázdné, takže kód můžete umístit na vlastní návrh</td></tr>
        <tr><td>Logo</td><td>Obrázek z vašeho zařízení umístěný doprostřed na malé podložce; <strong>Velikost loga (%)</strong> určuje jeho šířku</td></tr>
    </tbody>
</table>
<p>Když přidáte logo, kód vždy použije vysokou úroveň opravy chyb, aby šel přečíst, i když logo část kódu zakrývá. Vaše logo se zpracovává ve vašem prohlížeči a nikdy se nenahrává.</p>

<h2>Úrovně opravy chyb</h2>
<p>QR kódy obsahují dodatečná záložní data, takže je lze přečíst i při poškození nebo zakrytí části kódu. Vyšší úroveň je odolnější, ale kód je hustší.</p>
<table>
    <thead>
        <tr><th>Úroveň</th><th>Dokáže obnovit</th><th>Nejvhodnější pro</th></tr>
    </thead>
    <tbody>
        <tr><td>Nízká</td><td>Asi 7 %</td><td>Dlouhý text zobrazený na obrazovkách</td></tr>
        <tr><td>Střední</td><td>Asi 15 %</td><td>Většinu použití</td></tr>
        <tr><td>Kvartil</td><td>Asi 25 %</td><td>Tištěné kódy, které se mohou opotřebovat</td></tr>
        <tr><td>Vysoká</td><td>Asi 30 %</td><td>Malé potisky, drsné povrchy nebo logo uprostřed</td></tr>
    </tbody>
</table>

<h2>Tipy pro kódy, které se naskenují vždy</h2>
<ul>
    <li>Dbejte na silný kontrast: tmavý kód na světlém pozadí. Invertované nebo světlé kódy mnoho telefonů nenačte.</li>
    <li>U průhledného pozadí umístěte kód na světlou, jednolitou plochu, ne na fotografii nebo tmavou barvu.</li>
    <li>Nechte kolem kódu okraj alespoň 4 moduly. Skenery tuto volnou zónu potřebují, aby kód našly.</li>
    <li>Tiskněte kód široký alespoň 2 cm a větší, pokud ho budou lidé skenovat z dálky.</li>
    <li>Kratší obsah znamená jednodušší kód. Použijte krátký odkaz místo dlouhé adresy URL se sledovacími parametry.</li>
    <li>Při tisku ve velkém formátu použijte SVG, aby zůstaly hrany ostré.</li>
</ul>
