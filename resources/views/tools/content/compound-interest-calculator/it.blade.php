{{-- compound-interest-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Guarda crescere i tuoi soldi</h2>
<p>Inserisci un importo iniziale, quanto versi ogni mese, il tasso di interesse e per quanti anni risparmierai. Vedrai il saldo finale, quanta parte è composta da interessi e il tasso annuo effettivo per la capitalizzazione che scegli.</p>

<h2>Come si usa</h2>
<ol>
    <li>Inserisci l'<strong>Importo iniziale</strong> e il <strong>Versamento mensile</strong>.</li>
    <li>Inserisci il <strong>Tasso di interesse annuo</strong> e il numero di <strong>Anni</strong>.</li>
    <li>In <strong>Impostazioni</strong>, scegli con quale frequenza vengono capitalizzati gli interessi.</li>
    <li>Leggi il risultato. Si aggiorna mentre scrivi.</li>
</ol>

<h2>La formula</h2>
<table>
    <thead>
        <tr><th>Risultato</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Crescita mensile (g)</td><td>(1 + tasso ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Saldo finale</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Tasso annuo effettivo</td><td>(1 + tasso ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Interessi maturati</td><td>saldo finale − P − C × n</td></tr>
    </tbody>
</table>
<p>P è l'importo iniziale, C il versamento mensile, n il numero di mesi e k il numero di volte all'anno in cui gli interessi vengono capitalizzati (1, 4, 12 o 365).</p>

<h2>Esempio pratico</h2>
<p>Partendo da 10.000,00 e aggiungendo 200,00 al mese con un tasso del 7% capitalizzato mensilmente, dopo 10 anni hai 54.713,58. Hai versato 34.000,00, quindi 20.713,58 sono interessi.</p>
<x-calculator-example :tool="$tool" />

<h2>Il tempo fa la parte più importante</h2>
<p>Gli interessi generano altri interessi, quindi la crescita accelera quanto più aspetti. Con i numeri di sopra, 20 anni invece di 10 fanno più che raddoppiare il risultato, anche se aggiungi solo 24.000,00 in più. Iniziare presto conta più della frequenza di capitalizzazione.</p>
