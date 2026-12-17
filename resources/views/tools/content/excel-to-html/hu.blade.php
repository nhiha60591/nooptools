{{-- excel-to-html page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Alakítsa át a táblázatcellákat HTML-táblázattá</h2>
<p>Másolja ki a tartományt Excelből, Google Sheetsből vagy Numbersből, majd illessze be ide. Tiszta HTML-táblázatot kap, amelyet beilleszthet egy oldalba, e-mailbe vagy CMS-be, az előnézetben pedig láthatja, hogyan fog kinézni.</p>

<h2>Mire használhatja ezt a konvertert?</h2>
<ul>
    <li>Illessze be a cellákat közvetlenül a táblázatkezelőből (tabulátorral elválasztva), vagy használjon CSV-t.</li>
    <li>Használja az első sort fejlécként <code>&lt;th&gt;</code> cellákkal, vagy kapcsolja ki.</li>
    <li>A cellákon belüli sortöréseket <code>&lt;br&gt;</code> elemként őrzi meg.</li>
    <li>Biztonságos kimenet: a speciális karakterek escape-elve lesznek.</li>
</ul>

<h2>Excel átalakítása HTML-re</h2>
<ol>
    <li>Jelölje ki a cellákat a táblázatkezelőben, majd másolja ki őket.</li>
    <li>Illessze be a Bemenet panelbe.</li>
    <li>Válassza ki, hogy az első sor legyen-e fejléc.</li>
    <li>Másolja ki a HTML-t, vagy töltse le fájlként.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
