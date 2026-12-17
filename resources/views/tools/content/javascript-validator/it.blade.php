{{-- javascript-validator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Controlla la sintassi JavaScript</h2>
<p>Una parentesi o una virgola mancante può bloccare un'intera pagina. Incolla uno script, uno snippet da un ticket o un file di configurazione scritto in JavaScript e scopri esattamente dove la sintassi non è corretta.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Controllare il JavaScript moderno, incluse classi, async/await, optional chaining e moduli.</li>
    <li>Rilevare automaticamente i moduli (import/export) oppure scegliere tu Modulo o Script.</li>
    <li>Vedere la riga, la colonna e un indicatore dell'errore.</li>
    <li>Lavorare in sicurezza: il codice viene analizzato, mai eseguito.</li>
</ul>

<h2>Come usarlo</h2>
<ol>
    <li>Incolla il JavaScript nel riquadro di input oppure apri un file <code>.js</code>.</li>
    <li>Lascia Tipo di sorgente su Automatico oppure scegli Modulo o Script.</li>
    <li>Correggi la riga segnalata e controlla di nuovo.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
