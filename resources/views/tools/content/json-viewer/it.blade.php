{{-- json-viewer page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Esplora il JSON come albero</h2>
<p>Le risposte API lunghe e i file di configurazione sono difficili da leggere come testo grezzo. Incollali qui e sfoglia i dati come un albero: apri solo le parti che ti interessano, cerca una chiave o un valore e copia il percorso esatto di qualsiasi campo.</p>

<h2>Cosa puoi fare con questo visualizzatore JSON?</h2>
<ul>
    <li>Aprire e chiudere oggetti e array, oppure espandere e comprimere tutto in una volta.</li>
    <li>Vedere quanti elementi contiene ogni oggetto e array, come <code>{4}</code> o <code>[3]</code>.</li>
    <li>Cercare chiavi e valori. Le corrispondenze sono evidenziate e l'albero si apre per mostrarle.</li>
    <li>Fare clic su una riga per ottenere il suo percorso, come <code>$.employees.employee[0].firstName</code>, pronto da usare nel codice.</li>
    <li>Aprire con un clic i link presenti nei valori stringa.</li>
    <li>Copiare o scaricare il JSON formattato, con le chiavi ordinate se lo desideri.</li>
</ul>

<h2>Come visualizzare un JSON</h2>
<ol>
    <li>Incolla il tuo JSON nel riquadro Input, oppure fai clic su Apri file.</li>
    <li>Sfoglia l'albero a destra. Fai clic sulle frecce per aprire o chiudere un nodo.</li>
    <li>Scrivi nella casella di ricerca per trovare una chiave o un valore.</li>
    <li>Fai clic su una riga e usa Copia percorso per copiare la posizione in cui si trova nel documento.</li>
</ol>

<h2>Leggere l'albero</h2>
<table>
    <thead><tr><th>Visualizzato come</th><th>Significato</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Un oggetto con 3 chiavi.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Un array con 2 elementi. Gli elementi sono numerati a partire da 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Una stringa.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Un numero, un booleano e un valore vuoto.</td></tr>
    </tbody>
</table>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
