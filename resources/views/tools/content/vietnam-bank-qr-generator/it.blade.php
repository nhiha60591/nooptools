{{-- vietnam-bank-qr-generator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ricevi pagamenti con bonifico tramite codice QR</h2>
<p>VietQR è lo standard QR nazionale per i bonifici bancari in Vietnam, gestito da NAPAS. Chi paga inquadra il tuo codice con la sua app bancaria, vede già compilati banca, conto e nome, e conferma il bonifico. Nessun errore di battitura e nessuna commissione per il codice QR.</p>
<p>Questo strumento crea codici VietQR direttamente nel tuo browser. Il numero di conto e gli importi non vengono mai inviati ai nostri server e i codici non scadono.</p>

<h2>Come si usa</h2>
<ol>
    <li>Scegli la tua <strong>Banca</strong> e inserisci il <strong>Numero di conto</strong>.</li>
    <li>Scegli il <strong>Tipo</strong>: <strong>Statico</strong> per lasciare che sia chi paga a inserire l'importo, oppure <strong>Dinamico</strong> per includerlo.</li>
    <li>Per un codice dinamico, inserisci l'<strong>Importo (VND)</strong>.</li>
    <li>Se vuoi, aggiungi un <strong>ID transazione</strong>, come un numero di ordine o di fattura, e una <strong>Causale del bonifico</strong>.</li>
    <li>Scegli lo stile dei <strong>Punti</strong> e degli <strong>Angoli</strong>, il <strong>Colore</strong> e il <strong>Formato</strong> dell'immagine.</li>
    <li>Fai clic su <strong>Scarica</strong>, poi inquadra il codice con la tua app bancaria per controllare i dati prima di condividerlo.</li>
</ol>

<h2>Statico o dinamico?</h2>
<table>
    <thead>
        <tr><th></th><th>Statico</th><th>Dinamico</th></tr>
    </thead>
    <tbody>
        <tr><td>Contiene</td><td>Banca e numero di conto</td><td>Banca, numero di conto e importo</td></tr>
        <tr><td>Importo</td><td>Lo digita chi paga</td><td>Già compilato per chi paga</td></tr>
        <tr><td>Ideale per</td><td>Un cartello alla cassa di un negozio, una bancarella o un barattolo delle mance</td><td>Fatture, ordini online, affitti e spese condivise</td></tr>
        <tr><td>Riutilizzo</td><td>Si stampa una volta e vale per ogni pagamento</td><td>Va creato un nuovo codice per ogni importo</td></tr>
    </tbody>
</table>
<p>Entrambi i tipi possono includere un ID transazione e una causale del bonifico. L'ID transazione viene aggiunto all'inizio della causale, così compare nell'estratto conto e puoi abbinare ogni pagamento al relativo ordine.</p>

<h2>Cosa contiene un codice VietQR</h2>
<p>Il codice contiene testo nel formato EMVCo, usato dalle banche in tutto il mondo, con questi campi:</p>
<ul>
    <li>L'ID dello schema VietQR e il codice identificativo della banca (BIN) di 6 cifre, ad esempio <code>970436</code> per Vietcombank.</li>
    <li>Il tuo numero di conto e il codice del servizio per il bonifico su conto.</li>
    <li>La valuta (dong vietnamita) e il paese (Vietnam).</li>
    <li>Per un codice dinamico, l'importo.</li>
    <li>L'ID transazione nel campo di riferimento e la causale del bonifico, se li aggiungi.</li>
    <li>Un checksum, che permette alle app bancarie di capire se il codice è stato danneggiato o modificato.</li>
</ul>

<h2>Consigli</h2>
<ul>
    <li>Inquadra sempre un nuovo codice con la tua app bancaria e controlla il nome del titolare del conto che mostra.</li>
    <li>Usa il numero di conto che trovi nell'app bancaria, non il numero della carta.</li>
    <li>Scrivi causali brevi e senza accenti. Gli accenti vengono rimossi automaticamente.</li>
    <li>Se stampi un codice statico per una cassa, fallo largo almeno 3 cm e tienilo piano e pulito.</li>
</ul>
