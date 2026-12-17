{{-- timestamp-converter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti timestamp Unix e date</h2>
<p>Un timestamp Unix conta i secondi trascorsi dal 1 gennaio 1970 alle 00:00 UTC. Log, database e API lo usano perché è breve e non dipende dal fuso orario. Questo strumento trasforma un timestamp in una data leggibile e una data di nuovo in un timestamp.</p>

<h2>Cosa puoi fare con questo convertitore?</h2>
<ul>
    <li>Incolla secondi Unix, millisecondi Unix oppure una data come <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Vedi subito l'ora in secondi, millisecondi, ISO 8601, UTC e nel tuo fuso orario.</li>
    <li>Vedi quanto tempo fa, o quanto manca, a quel momento.</li>
</ul>

<h2>Come convertire un timestamp</h2>
<ol>
    <li>Incolla un timestamp o una data nel riquadro Input. Clicca su Esempio per provarne uno.</li>
    <li>Leggi ogni formato nel riquadro Output e copia quello che ti serve.</li>
</ol>

<h2>Formati dei timestamp</h2>
<table>
    <thead><tr><th>Formato</th><th>Esempio</th><th>Usato da</th></tr></thead>
    <tbody>
        <tr><td>Secondi Unix (10 cifre)</td><td><code>1767225600</code></td><td>La maggior parte dei database, PHP, Python, JWT</td></tr>
        <tr><td>Millisecondi Unix (13 cifre)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API JSON</td></tr>
    </tbody>
</table>
