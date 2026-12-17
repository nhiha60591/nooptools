{{-- json-multiline-string page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Inserisci testo su più righe in JSON</h2>
<p>Template, query SQL, corpi di email e prompt spesso devono essere inseriti in un valore JSON. JSON non ammette interruzioni di riga dentro le stringhe, quindi devono essere escape. Incolla il testo e ottieni una stringa JSON valida.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Escape di interruzioni di riga, tabulazioni, virgolette e barre rovesciate.</li>
    <li>Scegli se racchiudere il risultato tra virgolette.</li>
    <li>Decodifica una stringa JSON e riportala a testo leggibile.</li>
    <li>Mantieni invariate tutte le lingue e le emoji.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Incolla il testo nel riquadro Input.</li>
    <li>Scegli Codifica o Decodifica.</li>
    <li>Copia il risultato nel tuo JSON.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
