{{-- temperature-converter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertiți temperaturile</h2>
<p>Verificați vremea dintr-o altă țară, setați cuptorul după o rețetă străină sau lucrați în Kelvin pentru ora de fizică.</p>

<h2>Ce puteți face cu el?</h2>
<ul>
    <li>Acceptă grade Celsius, Fahrenheit, Kelvin și Rankine, inclusiv valori negative.</li>
    <li>Convertiți mai multe valori deodată, câte una pe linie.</li>
    <li>Adăugați o unitate după un număr, de exemplu <code>300 K</code>, pentru a converti acea linie din unitatea respectivă.</li>
    <li>Alegeți <em>Toate unitățile</em> pentru a vedea o valoare în fiecare unitate.</li>
</ul>

<h2>Cum se utilizează</h2>
<ol>
    <li>Alegeți unitățile din care și în care doriți să convertiți.</li>
    <li>Introduceți valorile, câte una pe linie.</li>
    <li>Copiați rezultatul sau folosiți Inversează pentru a converti înapoi.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
