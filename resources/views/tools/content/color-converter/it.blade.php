{{-- color-converter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti i colori tra HEX, RGB, HSL e OKLCH</h2>
<p>Incolla un colore in un formato CSS comune e ottienilo in tutti gli altri, con un campione visivo per verificarlo. Utile quando il file di progetto, la guida del brand e il tuo CSS usano formati diversi.</p>

<h2>Cosa puoi fare con questo convertitore di colori?</h2>
<ul>
    <li>Inserisci HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL o OKLCH.</li>
    <li>Mantieni la trasparenza: i colori con canale alfa, come <code>#3b82f680</code>, la conservano in ogni formato.</li>
    <li>Copia il risultato nella sintassi moderna dei colori CSS.</li>
</ul>

<h2>Come convertire un colore</h2>
<ol>
    <li>Incolla un colore nel riquadro Input.</li>
    <li>Controlla il campione, poi copia il formato che ti serve dal riquadro Output.</li>
</ol>

<h2>Quale formato di colore dovrei usare?</h2>
<table>
    <thead><tr><th>Formato</th><th>Ideale per</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>La forma più breve, supportata ovunque</td></tr>
        <tr><td>RGB</td><td>Lavorare direttamente con i canali rosso, verde e blu</td></tr>
        <tr><td>HSL</td><td>Schiarire, scurire o desaturare un colore a mano</td></tr>
        <tr><td>OKLCH</td><td>Palette di colori in cui passi di luminosità uguali appaiono uguali all'occhio</td></tr>
    </tbody>
</table>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
