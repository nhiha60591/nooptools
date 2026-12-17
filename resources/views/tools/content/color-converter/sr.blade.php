{{-- color-converter page content (sr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертујте боје између HEX, RGB, HSL и OKLCH</h2>
<p>Налепите боју у било ком уobičajenom CSS формату и добијте je у свим осталим, uz uzorak za proveru. Korisno kada se dizajn fajl, brend uputstvo i vaš CSS koriste različitim formatima.</p>

<h2>Šta možete da radite sa ovim konvertorom boja?</h2>
<ul>
    <li>Unesite HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL ili OKLCH.</li>
    <li>Zadržite providnost: boje sa alfa vrednošću, kao što je <code>#3b82f680</code>, zadržavaju je u svakom formatu.</li>
    <li>Kopirajte rezultat kao savremenu CSS sintaksu za boje.</li>
</ul>

<h2>Kako da konvertujete boju</h2>
<ol>
    <li>Nalepite boju u okno Улаз.</li>
    <li>Proverite uzorak, zatim kopirajte format koji vam treba iz okna Излаз.</li>
</ol>

<h2>Koji format boje da koristim?</h2>
<table>
    <thead><tr><th>Формат</th><th>Погодан за</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Najkraći oblik, podržan svuda</td></tr>
        <tr><td>RGB</td><td>Direktan rad sa crvenim, zelenim i plavim kanalima</td></tr>
        <tr><td>HSL</td><td>Ručno posvetljavanje, zatamnjivanje ili smanjenje zasićenosti boje</td></tr>
        <tr><td>OKLCH</td><td>Palete boja u kojima jednaki koraci svetlosti izgledaju jednako oku</td></tr>
    </tbody>
</table>

<h2>Primer</h2>
<x-tool-example :tool="$tool" />
