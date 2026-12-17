{{-- json-formatter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatta, valida e comprimi JSON</h2>
<p>Incolla il JSON di una risposta API, una riga di log o un file di configurazione e ottienine una versione con rientri, facile da leggere. Il formattatore verifica anche che il JSON sia valido e ti indica dove si trova l'errore.</p>

<h2>Cosa puoi fare con questo formattatore JSON?</h2>
<ul>
    <li>Formatta il JSON con rientri di 2 spazi, 4 spazi o tabulazioni.</li>
    <li>Comprimi il JSON su una sola riga per risparmiare spazio nelle richieste e nell'archiviazione.</li>
    <li>Ordina le chiavi degli oggetti in ordine alfabetico, così due documenti sono più facili da confrontare.</li>
    <li>Trova rapidamente gli errori di sintassi: il messaggio indica la riga e la colonna del problema.</li>
    <li>Apri un file <code>.json</code> dal tuo computer e scarica il risultato.</li>
</ul>

<h2>Come formattare il JSON</h2>
<ol>
    <li>Incolla il tuo JSON nel riquadro Input, oppure clicca su Apri file.</li>
    <li>Scegli Formatta o Comprimi, e il rientro che preferisci.</li>
    <li>Attiva Ordina chiavi se vuoi le chiavi in ordine alfabetico.</li>
    <li>Copia il risultato oppure scaricalo come file <code>.json</code>.</li>
</ol>

<h2>Errori JSON comuni</h2>
<table>
    <thead><tr><th>Errore</th><th>Correzione</th></tr></thead>
    <tbody>
        <tr><td>Virgola finale: <code>[1, 2,]</code></td><td>Rimuovi la virgola dopo l'ultimo elemento.</td></tr>
        <tr><td>Apici singoli: <code>{'a': 1}</code></td><td>Usa le virgolette doppie per chiavi e stringhe.</td></tr>
        <tr><td>Chiavi senza virgolette: <code>{a: 1}</code></td><td>Metti ogni chiave tra virgolette doppie.</td></tr>
        <tr><td>Commenti: <code>// nota</code></td><td>Rimuovili. Il JSON non ammette commenti.</td></tr>
    </tbody>
</table>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
