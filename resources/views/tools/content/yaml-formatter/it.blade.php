{{-- yaml-formatter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Un YAML in ordine, di cui ti puoi fidare</h2>
<p>YAML si basa sull'indentazione, quindi basta uno spazio sbagliato per rendere inutilizzabile un file di configurazione. Questo strumento controlla il file e lo riscrive con un'indentazione uniforme, senza modificare alcun valore.</p>

<h2>Come formattare YAML</h2>
<ol>
    <li>Incolla il tuo YAML oppure apri un file.</li>
    <li>Scegli 2 o 4 spazi.</li>
    <li>Attiva <strong>Ordina chiavi</strong> se vuoi le chiavi in ordine alfabetico.</li>
    <li>Copia o scarica il risultato. Se il file contiene un errore, vedrai la riga e la colonna in cui si trova.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />

<h2>Errori comuni in YAML</h2>
<ul>
    <li>Usare le tabulazioni al posto degli spazi</li>
    <li>Dimenticare lo spazio dopo i due punti, come in <code>name:Demo</code></li>
    <li>Scrivere una versione come <code>1.10</code> senza apici, che molti programmi leggono come il numero 1,1</li>
</ul>
