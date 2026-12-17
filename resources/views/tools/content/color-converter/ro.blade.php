{{-- color-converter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește culorile între HEX, RGB, HSL și OKLCH</h2>
<p>Lipește o culoare în orice format CSS obișnuit și obține-o în toate celelalte, cu o mostră vizuală pentru verificare. Util când un fișier de design, un ghid de brand și CSS-ul tău folosesc formate diferite.</p>

<h2>Ce poți face cu acest convertor de culori?</h2>
<ul>
    <li>Introdu HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL sau OKLCH.</li>
    <li>Păstrează transparența: culorile cu canal alfa, precum <code>#3b82f680</code>, o păstrează în fiecare format.</li>
    <li>Copiază rezultatul ca sintaxă modernă de culori CSS.</li>
</ul>

<h2>Cum convertești o culoare</h2>
<ol>
    <li>Lipește o culoare în panoul de intrare.</li>
    <li>Verifică mostra, apoi copiază formatul de care ai nevoie din panoul de ieșire.</li>
</ol>

<h2>Ce format de culoare ar trebui să folosesc?</h2>
<table>
    <thead><tr><th>Format</th><th>Potrivit pentru</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Cea mai scurtă formă, acceptată peste tot</td></tr>
        <tr><td>RGB</td><td>Lucrul direct cu canalele roșu, verde și albastru</td></tr>
        <tr><td>HSL</td><td>Modificarea manuală a luminozității sau saturației unei culori</td></tr>
        <tr><td>OKLCH</td><td>Palete de culori în care pașii egali de luminozitate arată egali cu ochiul</td></tr>
    </tbody>
</table>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
