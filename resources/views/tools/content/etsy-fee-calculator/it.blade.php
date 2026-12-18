{{-- etsy-fee-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Scopri quanto ti resta da ogni vendita su Etsy</h2>
<p>Etsy trattiene diverse piccole commissioni su ogni ordine e, sommate, pesano parecchio. Inserisci un prodotto e il calcolatore mostra ogni commissione, il tuo profitto, il tuo margine e il prezzo più basso che copre comunque i tuoi costi.</p>

<h2>Come si usa</h2>
<ol>
    <li>Inserisci il <strong>Prezzo dell'articolo</strong> che l'acquirente paga per il prodotto.</li>
    <li>Inserisci la <strong>Spedizione addebitata</strong> all'acquirente, oppure 0 per la spedizione gratuita.</li>
    <li>Inserisci <strong>I tuoi costi</strong>: materiali, imballaggio e spese postali che paghi tu.</li>
    <li>In <strong>Impostazioni</strong>, scegli il <strong>Paese del negozio</strong> e indica se la vendita proviene da <strong>Offsite Ads</strong>.</li>
    <li>Leggi profitto, margine, commissioni e prezzo di pareggio. Si aggiornano mentre scrivi.</li>
</ol>

<h2>Le commissioni Etsy in sintesi</h2>
<table>
    <thead>
        <tr><th>Commissione</th><th>Tariffa</th><th>Applicata su</th></tr>
    </thead>
    <tbody>
        <tr><td>Commissione di inserzione</td><td>0,20 USD</td><td>Ogni articolo venduto</td></tr>
        <tr><td>Commissione di transazione</td><td>6,5%</td><td>Prezzo dell'articolo + spedizione</td></tr>
        <tr><td>Elaborazione pagamento (USA, Canada, Australia)</td><td>3% + 0,25</td><td>Totale ordine</td></tr>
        <tr><td>Elaborazione pagamento (Regno Unito)</td><td>4% + 0,20</td><td>Totale ordine</td></tr>
        <tr><td>Elaborazione pagamento (UE)</td><td>4% + 0,30</td><td>Totale ordine</td></tr>
        <tr><td>Offsite Ads</td><td>15%, oppure 12% per i negozi oltre 10.000 USD all'anno</td><td>Ordini provenienti da un annuncio, fino a 100 per ordine</td></tr>
    </tbody>
</table>
<p>Non sono incluse le commissioni operative normative, la conversione di valuta e l'imposta sulle vendite.</p>

<h2>Esempio pratico</h2>
<p>Un negozio statunitense vende un articolo a 25,00 e addebita 5,00 di spedizione. Materiali, imballaggio e spese postali costano 12,00. Le commissioni di Etsy ammontano a 3,30, circa l'11% dell'ordine, e il profitto è di 14,70.</p>
<x-calculator-example :tool="$tool" />

<h2>Consigli per tenere di più da ogni vendita</h2>
<ul>
    <li>Etsy applica le sue commissioni anche sulla spedizione, quindi includi le vere spese postali in <strong>I tuoi costi</strong>.</li>
    <li>Controlla il margine con Offsite Ads attivo prima di stabilire un prezzo.</li>
    <li>Non fissare mai un prezzo inferiore a quello di pareggio, altrimenti ogni vendita sarà in perdita.</li>
</ul>
