{{-- number-base-converter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Átváltás hexadecimális, decimális, bináris és oktális számrendszer között</h2>
<p>Írj be egy számot bármelyik számrendszerben, és azonnal látod mind a négy alakját. Hasznos színkódokhoz, bitjelzőkhöz, memóriacímekhez és fájljogosultságokhoz.</p>

<h2>Mire használhatod ezt a számrendszer-váltót?</h2>
<ul>
    <li>Egy lépésben válthatsz hexadecimálisból decimálisba, decimálisból hexadecimálisba, binárisból decimálisba és így tovább.</li>
    <li>Használhatsz előtagokat, mint a <code>0x</code>, <code>0b</code> és <code>0o</code>, vagy magad választhatod ki a bemeneti számrendszert.</li>
    <li>Egyszerre sok számot válthatsz át, soronként egyet.</li>
    <li>Nagyon nagy és negatív számokkal is dolgozhatsz úgy, hogy a számjegyek nem vesznek el.</li>
    <li>A bináris számokat könnyű olvasni: négybites csoportokra vannak bontva.</li>
</ul>

<h2>Így válthatsz át egy számot</h2>
<ol>
    <li>Írd vagy illeszd be a számokat a Bemenet panelbe, soronként egyet.</li>
    <li>Hagyd a Forrás mezőt Automatikus felismerésen, vagy válaszd ki azt a számrendszert, amelyben beírtad.</li>
    <li>Másold ki az eredményt a kívánt számrendszerben.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
