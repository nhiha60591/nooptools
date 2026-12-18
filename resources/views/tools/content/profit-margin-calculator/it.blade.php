{{-- profit-margin-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margine, ricarico e prezzo in un unico posto</h2>
<p>Inserisci quanto ti costa un articolo e a quanto lo vendi per vedere profitto, margine e ricarico. Oppure parti da un margine o da un ricarico desiderato per trovare il prezzo giusto.</p>

<h2>Come si usa</h2>
<ol>
    <li>In <strong>Impostazioni</strong>, scegli una <strong>Modalità</strong>.</li>
    <li>Inserisci il <strong>Costo</strong> dell'articolo.</li>
    <li>Inserisci il <strong>Prezzo di vendita</strong>, il <strong>Margine desiderato</strong> o il <strong>Ricarico desiderato</strong>, a seconda della modalità.</li>
    <li>Leggi il risultato. Si aggiorna mentre digiti.</li>
</ol>

<h2>Le formule</h2>
<table>
    <thead>
        <tr><th>Risultato</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Profitto</td><td>prezzo − costo</td></tr>
        <tr><td>Margine</td><td>(prezzo − costo) ÷ prezzo</td></tr>
        <tr><td>Ricarico</td><td>(prezzo − costo) ÷ costo</td></tr>
        <tr><td>Prezzo dal margine</td><td>costo ÷ (1 − margine)</td></tr>
        <tr><td>Prezzo dal ricarico</td><td>costo × (1 + ricarico)</td></tr>
    </tbody>
</table>

<h2>Esempio pratico</h2>
<p>Un articolo costa 40,00 e viene venduto a 100,00. Il profitto è 60,00, con un margine del 60% e un ricarico del 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margine o ricarico?</h2>
<p>A parità di prezzo, il margine è sempre inferiore al ricarico. Un ricarico del 50% corrisponde a un margine di solo 33,33%, quindi assicurati di sapere a quale dei due si riferisce un prezzo obiettivo.</p>
