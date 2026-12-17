{{-- css-validator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Controlla il CSS per errori</h2>
<p>Un refuso in un nome di proprietà o un valore sbagliato fa sì che il browser ignori in silenzio quella riga. Questo validatore elenca ogni problema con il relativo numero di riga, così puoi correggerlo prima che arrivi in produzione.</p>

<h2>Cosa controlla il validatore CSS?</h2>
<ul>
    <li>Proprietà sconosciute, come <code>colr</code> invece di <code>color</code>.</li>
    <li>Valori non validi, come <code>width: 10 px</code> o troppi valori per <code>margin</code>.</li>
    <li>Selettori non validi e regole senza selettore.</li>
    <li>Parentesi graffe mancanti o in eccesso, e regole at sconosciute.</li>
    <li>CSS moderno: proprietà personalizzate, nesting, <code>@layer</code>, <code>@container</code> e altro ancora.</li>
</ul>

<h2>Come validare il CSS</h2>
<ol>
    <li>Incolla il foglio di stile nel riquadro Input, oppure apri un file <code>.css</code>.</li>
    <li>Leggi il report: ogni problema mostra il suo numero di riga.</li>
    <li>Correggi le righe nel tuo editor e incolla di nuovo il codice per verificare.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
