{{-- latex-table-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>LaTeX táblázatok készítése táblázatkezelőből</h2>
<p>A LaTeX tabular környezet kézi megírása azzal jár, hogy számolni kell az &amp; jeleket, és escapelni kell a speciális karaktereket. Illessze be az eredményeket Excelből, Google Sheetsből vagy CSV-fájlból, és kapjon olyan táblázatot, amely készen áll a dolgozatába vagy szakdolgozatába.</p>

<h2>Mire használhatja?</h2>
<ul>
    <li>Teljes <code>table</code> és <code>tabular</code> környezet létrehozása.</li>
    <li>A <code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> és más speciális karakterek escapelése.</li>
    <li>A fejléc sor félkövérré tétele és keretvonalak hozzáadása, vagy minimális megjelenés megtartása.</li>
    <li>Oszlopok igazítása balra, középre vagy jobbra.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Másolja ki a cellákat a táblázatkezelőből, és illessze be a Bemenet panelbe.</li>
    <li>Válassza ki az igazítást, a fejlécet és a keretvonalakat.</li>
    <li>Másolja a LaTeX kódot a dokumentumába, és szerkessze a táblázat címét.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
