{{-- binary-to-text page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bináris kódok és ASCII-kódok átalakítása szöveggé</h2>
<p>A számítógépek a szöveget számokként tárolják. Ez az eszköz ezeket a számokat olvasható szöveggé alakítja vissza, vagy a szöveget bináris, hexadecimális, oktális vagy decimális kódokká alakítja rejtvényekhez, órai anyagokhoz és hibakereséshez.</p>

<h2>Mire használhatja ezt az átalakítót?</h2>
<ul>
    <li>A <code>01001000 01101001</code> típusú bináris kódokat szöveggé fejtheti vissza.</li>
    <li>Az olyan ASCII-kódokat, mint a <code>72 101 108 108 111</code>, szavakká alakíthatja.</li>
    <li>Szöveget bináris, hexadecimális, oktális vagy decimális formátumba kódolhat.</li>
    <li>A bájtokat szóközzel, vesszővel vagy elválasztó nélkül is beillesztheti.</li>
    <li>Bármely nyelvet és emojit használhat: a bájtokat UTF-8-ként értelmezi.</li>
</ul>

<h2>Hogyan alakíthat binárist szöveggé?</h2>
<ol>
    <li>Illessze be a kódokat a Bemenet panelbe.</li>
    <li>Válassza ki a formátumot: Bináris, Hexadecimális, Decimális vagy Oktális.</li>
    <li>A Csere gombbal a szöveget vissza tudja alakítani kódokká.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
