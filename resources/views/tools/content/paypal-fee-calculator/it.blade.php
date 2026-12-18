{{-- paypal-fee-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calcola le commissioni PayPal in entrambe le direzioni</h2>
<p>Scopri quanto trattiene PayPal da un pagamento, o quanto richiedere per ricevere l'importo esatto al netto delle commissioni.</p>

<h2>Come si usa</h2>
<ol>
    <li>In <strong>Impostazioni</strong>, scegli una <strong>Modalità</strong>: "Commissione sull'importo" o "Importo da richiedere".</li>
    <li>Inserisci l'<strong>Importo del pagamento</strong> oppure l'<strong>Importo che vuoi ricevere</strong>.</li>
    <li>Scegli il <strong>Tipo di pagamento</strong> e attiva <strong>Internazionale</strong> per i pagamenti provenienti da un altro paese.</li>
    <li>Leggi la commissione e l'importo che ricevi o che dovresti richiedere.</li>
</ol>

<h2>Le commissioni PayPal in sintesi (USA)</h2>
<table>
    <thead>
        <tr><th>Tipo di pagamento</th><th>Commissione</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Pagamento con carta</td><td>2,99% + 0,49</td></tr>
        <tr><td>Beni e servizi</td><td>2,99%</td></tr>
        <tr><td>Pagamenti internazionali</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Le commissioni di conversione valuta non sono incluse.</p>

<h2>Esempio pratico</h2>
<p>Un cliente paga 100,00 tramite PayPal Checkout. PayPal trattiene 3,98, quindi sul tuo conto arrivano 96,02. Per ricevere l'intero importo di 100,00, richiedi invece 104,12.</p>
<x-calculator-example :tool="$tool" />
