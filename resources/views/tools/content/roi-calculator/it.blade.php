{{-- roi-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ne è valsa la pena?</h2>
<p>Il ritorno sull'investimento (ROI) mostra quanto ha reso un investimento rispetto a quanto è costato. Inserisci quanto hai investito e quanto hai ricevuto per vedere il guadagno, il ROI e il multiplo del capitale. Aggiungi per quanto tempo hai detenuto l'investimento per vedere il ROI annualizzato, così puoi confrontare investimenti di durata diversa.</p>

<h2>Come si usa</h2>
<ol>
    <li>Inserisci l'<strong>Importo investito</strong>, commissioni incluse.</li>
    <li>Inserisci l'<strong>Importo ricevuto</strong>: il prezzo di vendita o il valore attuale, più gli eventuali redditi distribuiti.</li>
    <li>Se vuoi, inserisci gli <strong>Anni di detenzione</strong>.</li>
    <li>Leggi il risultato. Si aggiorna mentre scrivi.</li>
</ol>

<h2>Le formule</h2>
<table>
    <thead>
        <tr><th>Risultato</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Guadagno</td><td>ricevuto − investito</td></tr>
        <tr><td>ROI</td><td>(ricevuto − investito) ÷ investito</td></tr>
        <tr><td>ROI annualizzato</td><td>(ricevuto ÷ investito)<sup>1 ÷ anni</sup> − 1</td></tr>
        <tr><td>Multiplo del capitale</td><td>ricevuto ÷ investito</td></tr>
    </tbody>
</table>

<h2>Esempio pratico</h2>
<p>Investi 10.000,00 e ne ricevi 15.000,00 dopo 3 anni. Il guadagno è di 5.000,00, un ROI del 50%, pari al 14,47% annuo annualizzato.</p>
<x-calculator-example :tool="$tool" />

<h2>Perché il ROI annualizzato è importante</h2>
<p>Un rendimento del 50% sembra migliore del 30%, ma non se ci sono voluti dieci anni invece di due. Il ROI annualizzato riporta entrambi sulla stessa scala annua: il 50% in 10 anni equivale a circa il 4,1% annuo, mentre il 30% in 2 anni equivale a circa il 14% annuo.</p>
