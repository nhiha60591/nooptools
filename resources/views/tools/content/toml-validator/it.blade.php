{{-- toml-validator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Valida i file di configurazione TOML</h2>
<p>TOML è il formato di configurazione alla base di Cargo, pyproject.toml, Hugo e molti altri strumenti. Una virgoletta mancante o una chiave duplicata possono bloccare una build. Incolla qui il tuo file per trovare rapidamente il problema.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Controllare la sintassi secondo TOML 1.0.</li>
    <li>Vedere la riga e la colonna esatte del primo errore.</li>
    <li>Individuare chiavi duplicate, date non valide e stringhe o array non chiusi.</li>
    <li>Ottenere il conteggio di tabelle e chiavi quando il file è valido.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Incolla il TOML nel riquadro Input, oppure apri un file <code>.toml</code>.</li>
    <li>Leggi il risultato: valido, oppure l'errore con la sua riga e colonna.</li>
    <li>Correggi la riga e controlla di nuovo.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
