{{-- savings-goal-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Trasforma un obiettivo in un piano mensile</h2>
<p>Che si tratti dell'anticipo per una casa, di un'auto o di un fondo di emergenza, inserisci quanto ti serve, quanto hai già risparmiato, il tasso di interesse e quando ti servono i soldi. Vedrai quanto mettere da parte ogni mese per arrivarci.</p>

<h2>Come si usa</h2>
<ol>
    <li>Inserisci il tuo <strong>Obiettivo di risparmio</strong> e i tuoi <strong>Risparmi attuali</strong>.</li>
    <li>Inserisci il <strong>Tasso di interesse annuo</strong> che maturano i tuoi risparmi. Usa 0% per i contanti.</li>
    <li>Inserisci gli <strong>Anni per raggiungere l'obiettivo</strong>.</li>
    <li>Leggi il versamento mensile. Si aggiorna mentre scrivi.</li>
</ol>

<h2>La formula</h2>
<table>
    <thead>
        <tr><th>Risultato</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Crescita mensile (g)</td><td>1 + tasso ÷ 12</td></tr>
        <tr><td>Ancora necessario</td><td>obiettivo − risparmi attuali × g<sup>n</sup></td></tr>
        <tr><td>Versamento mensile</td><td>ancora necessario × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n è il numero di mesi. Senza interessi, il versamento mensile è semplicemente ciò che serve ancora ÷ n.</p>

<h2>Esempio pratico</h2>
<p>Per arrivare a 50.000,00 in 5 anni, con 5.000,00 già risparmiati e un tasso del 4%, devi versare 662,08 al mese. In totale versi 39.724,61 e gli interessi aggiungono 5.275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Per non mollare</h2>
<ul>
    <li><strong>Automatizza.</strong> Imposta un bonifico periodico il giorno dello stipendio, così i soldi vengono messi da parte prima che tu possa spenderli.</li>
    <li><strong>Prenditi più tempo.</strong> Un anno in più riduce il versamento mensile e lascia lavorare di più gli interessi.</li>
    <li><strong>Ricontrolla.</strong> Quando cambiano il tasso o i tuoi risparmi, inserisci i nuovi valori per mantenere il piano in carreggiata.</li>
</ul>
