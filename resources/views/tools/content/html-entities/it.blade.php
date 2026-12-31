{{-- html-entities page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mostra codice e simboli in HTML in modo sicuro</h2>
<p>Usa questo strumento per inserire un esempio di codice in un articolo del blog, oppure per ripulire un testo pieno di codici come <code>&amp;amp;</code> e <code>&amp;#39;</code>.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />

<h2>Entità più comuni</h2>
<table>
    <thead>
        <tr><th>Carattere</th><th>Entità</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Spazio unificatore</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Serve codificare le lettere accentate?</h2>
<p>Non in una normale pagina web. Se il file è salvato in UTF-8, lettere come é o à vengono visualizzate correttamente così come sono. Codificale solo per sistemi datati o email che non le gestiscono bene.</p>
