{{-- mortgage-calculator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>La tua rata mensile completa per la casa</h2>
<p>La rata di un mutuo non è solo il finanziamento in sé. Inserisci il prezzo della casa, l'anticipo, il tasso di interesse e la durata, poi aggiungi IMU, assicurazione casa e spese condominiali per vedere quanto pagherai davvero ogni mese.</p>

<h2>Come si usa</h2>
<ol>
    <li>Inserisci il <strong>Prezzo della casa</strong> e l'<strong>Anticipo</strong> come percentuale del prezzo.</li>
    <li>Inserisci il <strong>Tasso di interesse annuo</strong> e la <strong>Durata del mutuo (anni)</strong>.</li>
    <li>Inserisci l'<strong>IMU all'anno</strong> e l'<strong>Assicurazione casa all'anno</strong>, ed eventuali <strong>Spese condominiali al mese</strong>. Lasciali a 0 per vedere solo capitale e interessi.</li>
    <li>Leggi il risultato. Si aggiorna mentre scrivi.</li>
</ol>

<h2>La formula</h2>
<table>
    <thead>
        <tr><th>Risultato</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Importo del mutuo (P)</td><td>prezzo della casa − anticipo</td></tr>
        <tr><td>Capitale e interessi</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Rata mensile</td><td>capitale e interessi + (IMU + assicurazione) ÷ 12 + spese condominiali</td></tr>
        <tr><td>Interessi totali</td><td>capitale e interessi × n − P</td></tr>
    </tbody>
</table>
<p>r è il tasso mensile (tasso annuo ÷ 12) e n il numero di rate mensili (anni × 12).</p>

<h2>Esempio pratico</h2>
<p>Una casa da 400.000,00 con il 20% di anticipo lascia un mutuo di 320.000,00. Al 6,5% su 30 anni, capitale e interessi sono 2.022,62 al mese. Con 4.800,00 di IMU e 1.500,00 di assicurazione all'anno, la rata completa è di 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Prima di fare richiesta</h2>
<ul>
    <li><strong>PMI.</strong> Con un anticipo inferiore al 20%, i finanziatori spesso aggiungono un'assicurazione privata sul mutuo (PMI). Aggiungi il suo costo annuo al campo dell'assicurazione.</li>
    <li><strong>Spese di chiusura.</strong> Le spese alla firma sono di solito il 2–5% del mutuo e non fanno parte della rata mensile.</li>
    <li><strong>Durata.</strong> Un mutuo a 15 anni ha una rata più alta di uno a 30 anni, ma molti meno interessi totali.</li>
</ul>
