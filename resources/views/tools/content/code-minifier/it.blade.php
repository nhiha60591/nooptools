{{-- code-minifier page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>File più leggeri, pagine più veloci</h2>
<p>I commenti e il rientro del codice aiutano le persone a leggerlo, ma i browser non ne hanno bisogno. Eliminandoli i file diventano più piccoli, quindi c'è meno da scaricare.</p>

<h2>Come minificare il codice</h2>
<ol>
    <li>Scegli HTML, CSS o JavaScript.</li>
    <li>Incolla il tuo codice oppure apri un file.</li>
    <li>Copia o scarica il risultato. Le dimensioni sono indicate sotto ogni riquadro.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />

<h2>Cosa viene mantenuto</h2>
<ul>
    <li>Il testo all'interno di <code>&lt;pre&gt;</code> e <code>&lt;textarea&gt;</code>, dove gli spazi sono visibili</li>
    <li>I commenti di licenza che iniziano con <code>/*!</code></li>
    <li>Gli stili e gli script all'interno di una pagina HTML, che vengono minificati a loro volta</li>
</ul>
