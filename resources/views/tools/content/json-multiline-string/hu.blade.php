{{-- json-multiline-string page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Többsoros szöveg beillesztése JSON-be</h2>
<p>Sablonok, SQL-lekérdezések, e-mail törzsek és promptok gyakran JSON-érték részeként szerepelnek. A JSON nem engedi a sortöréseket a karakterláncokban, ezért ezeket escape-elni kell. Illeszd be a szöveget, és érvényes JSON-karakterláncot kapsz.</p>

<h2>Mire használhatod?</h2>
<ul>
    <li>Sortörések, tabulátorok, idézőjelek és fordított perjelek escape-elése.</li>
    <li>Választhatod, hogy az eredmény idézőjelek közé kerüljön-e.</li>
    <li>JSON-karakterlánc visszaalakítása olvasható szöveggé.</li>
    <li>Bármilyen nyelv és emoji megmarad eredeti formájában.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illeszd be a szöveget a Bemenet panelbe.</li>
    <li>Válaszd a Kódolás vagy a Dekódolás lehetőséget.</li>
    <li>Másold az eredményt a JSON-odba.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
