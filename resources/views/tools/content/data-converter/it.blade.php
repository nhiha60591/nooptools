{{-- data-converter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti tra JSON, YAML, XML e CSV</h2>
<p>Sposta i dati tra formati senza scrivere uno script. Trasforma la risposta di un'API JSON in YAML per un file di configurazione, un export CSV in JSON per la tua app o un feed XML in JSON su cui lavorare.</p>

<h2>Cosa puoi fare con questo convertitore?</h2>
<ul>
    <li>Convertire in qualsiasi direzione tra JSON, YAML, XML e CSV.</li>
    <li>Fare clic su Scambia per trasformare l'output in input e invertire la direzione.</li>
    <li>Ottenere numeri e valori vero/falso da CSV e XML come numeri e booleani reali in JSON e YAML.</li>
    <li>Vedere un errore chiaro con il numero di riga quando un file CSV è malformato.</li>
    <li>Scaricare il risultato con l'estensione corretta.</li>
</ul>

<h2>Come convertire i dati</h2>
<ol>
    <li>Incolla i dati nel riquadro Input oppure fai clic su Apri file.</li>
    <li>Scegli i formati Da e A.</li>
    <li>Copia il risultato o scaricalo.</li>
</ol>

<h2>Quale formato devo usare?</h2>
<table>
    <thead><tr><th>Formato</th><th>Ideale per</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API e applicazioni web</td></tr>
        <tr><td>YAML</td><td>File di configurazione modificati manualmente, come Docker Compose, Kubernetes e pipeline CI</td></tr>
        <tr><td>XML</td><td>API meno recenti, feed e documenti con attributi</td></tr>
        <tr><td>CSV</td><td>Tabelle per fogli di calcolo come Excel e Fogli Google</td></tr>
    </tbody>
</table>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
