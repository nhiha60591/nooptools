{{-- html-to-markdown page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod HTML na Markdown</h2>
<p>Tento převodník přemění HTML na přehledný Markdown. Vložte webovou stránku, šablonu e-mailu nebo export z CMS a získáte Markdown, který můžete použít v README, v generátoru statických stránek jako Hugo nebo Jekyll, na wiki nebo na dokumentačním webu.</p>

<h2>Co s tímto převodníkem můžete dělat?</h2>
<ul>
    <li>Převádět nadpisy, odstavce, tučný a kurzivní text, odkazy, obrázky, citace a bloky kódu.</li>
    <li>Zachovat vnořené odrážkové a číslované seznamy se správným odsazením.</li>
    <li>Zvolit CommonMark nebo GitHub Flavored Markdown (GFM). GFM přidává tabulky, přeškrtnutí a seznamy úkolů.</li>
    <li>Otevřít soubor .html ze svého počítače a poté výsledek zkopírovat nebo stáhnout jako soubor .md.</li>
    <li>Používat na systémech Windows, macOS, Linux, Android a iOS v libovolném moderním prohlížeči.</li>
</ul>

<h2>Jak převést HTML na Markdown</h2>
<ol>
    <li>Vložte HTML do panelu Vstup, nebo kliknutím na Otevřít soubor načtěte soubor .html.</li>
    <li>Vyberte variantu Markdownu: GitHub Flavored pro tabulky a seznamy úkolů, CommonMark pro přísný standard.</li>
    <li>Markdown se zobrazí v panelu Výstup už během psaní.</li>
    <li>Kliknutím na Kopírovat výsledek zkopírujte, nebo na Stáhnout jej uložte jako soubor .md.</li>
</ol>

<h2>Jak to funguje?</h2>
<p>Vaše HTML zpracovává vestavěný HTML parser vašeho prohlížeče, tedy stejný, který zobrazuje webové stránky. I nepřehledný nebo neúplný kód se proto čte stejně, jako by ho četl prohlížeč. Skripty, styly a formuláře se ignorují a nic se nikdy nespouští ani nestahuje.</p>
<p>Převod probíhá zcela ve vašem zařízení. Vaše HTML se nikdy nenahrává na naše servery.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
