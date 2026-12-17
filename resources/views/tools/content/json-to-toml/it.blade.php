{{-- json-to-toml page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti JSON in TOML</h2>
<p>Hai bisogno di un file di configurazione in TOML ma i dati sono in JSON? Incollali qui. Gli oggetti annidati diventano tabelle TOML e gli elenchi di oggetti diventano array di tabelle.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Trasformare gli oggetti annidati in <code>[tabelle]</code>.</li>
    <li>Trasformare gli elenchi di oggetti in <code>[[array di tabelle]]</code>.</li>
    <li>Saltare i valori null, che TOML non supporta.</li>
    <li>Scaricare il risultato come file <code>.toml</code>.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Incolla un oggetto JSON nel riquadro di input.</li>
    <li>Controlla l'output TOML.</li>
    <li>Copialo o scaricalo.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
