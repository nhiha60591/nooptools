{{-- loan-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Quanto costa davvero un prestito</h2>
<p>Inserisci quanto vuoi chiedere in prestito, il tasso di interesse annuo e in quanto tempo vuoi restituirlo. Vedrai la rata mensile, gli interessi totali, il totale che paghi e quando finisce il prestito. Aggiungi un versamento mensile extra per scoprire quanto prima finisci di pagare e quanti interessi risparmi.</p>

<h2>Come si usa</h2>
<ol>
    <li>Inserisci l'<strong>Importo del prestito</strong>.</li>
    <li>Inserisci il <strong>Tasso di interesse annuo</strong> indicato nell'offerta del tuo prestito.</li>
    <li>In <strong>Impostazioni</strong>, scegli se la durata è in anni o in mesi, poi inserisci la <strong>Durata del prestito</strong>.</li>
    <li>Se vuoi, inserisci un <strong>Versamento mensile extra</strong>.</li>
    <li>Leggi il risultato. Si aggiorna mentre scrivi.</li>
</ol>

<h2>La formula</h2>
<table>
    <thead>
        <tr><th>Risultato</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Tasso mensile (r)</td><td>tasso annuo ÷ 12</td></tr>
        <tr><td>Rata mensile</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Totale pagato</td><td>rata mensile × n</td></tr>
        <tr><td>Interessi totali</td><td>totale pagato − P</td></tr>
    </tbody>
</table>
<p>P è l'importo del prestito e n il numero di rate mensili. Con i versamenti extra, il prestito viene estinto mese per mese: gli interessi di ogni mese sono calcolati sul debito residuo, e la parte restante della rata riduce il debito.</p>

<h2>Esempio pratico</h2>
<p>Un prestito di 20.000,00 al 6,5% annuo per 5 anni ha una rata mensile di 391,32. Con 60 rate paghi 23.479,38, di cui 3.479,38 di interessi.</p>
<x-calculator-example :tool="$tool" />

<h2>Come pagare meno interessi</h2>
<ul>
    <li><strong>Versa una somma extra ogni mese.</strong> Nell'esempio sopra, 100,00 in più al mese chiudono il prestito con 13 mesi di anticipo e fanno risparmiare 823,87 di interessi.</li>
    <li><strong>Scegli una durata più breve.</strong> La rata mensile è più alta, ma gli interessi hanno meno tempo per accumularsi.</li>
    <li><strong>Confronta i tassi.</strong> Anche mezzo punto percentuale fa una differenza concreta su un prestito alto o lungo.</li>
</ul>
<p>Verifica con il tuo finanziatore che i versamenti extra siano destinati al capitale e che non ci siano penali di estinzione anticipata.</p>
