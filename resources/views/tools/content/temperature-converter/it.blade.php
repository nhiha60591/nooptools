{{-- temperature-converter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti le temperature</h2>
<p>Controlla il meteo in un altro paese, imposta un forno da una ricetta straniera o lavora in Kelvin per la lezione di scienze.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Supporta Celsius, Fahrenheit, Kelvin e Rankine, compresi i valori negativi.</li>
    <li>Converti molti valori in una volta sola, uno per riga.</li>
    <li>Aggiungi un'unità dopo un numero, come <code>300 K</code>, per convertire quella riga a partire da essa.</li>
    <li>Scegli <em>Tutte le unità</em> per vedere un valore in ogni unità.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Scegli le unità di partenza e di arrivo.</li>
    <li>Inserisci i valori, uno per riga.</li>
    <li>Copia il risultato oppure usa Scambia per convertire di nuovo nel senso opposto.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
