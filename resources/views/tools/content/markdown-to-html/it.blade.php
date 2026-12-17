{{-- markdown-to-html page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti Markdown in HTML</h2>
<p>Scrivi in Markdown e ottieni HTML pulito da incollare in un CMS, in un template di email o in una pagina web. Un'anteprima in tempo reale mostra come apparirà il risultato mentre scrivi.</p>

<h2>Cosa puoi fare con questo convertitore?</h2>
<ul>
    <li>Convertire Markdown in stile GitHub: titoli, elenchi, link, immagini, tabelle, elenchi di attività e blocchi di codice delimitati.</li>
    <li>Vedere in tempo reale l'anteprima dell'HTML generato sotto l'editor.</li>
    <li>Aprire un file <code>.md</code> e scaricare il risultato come file <code>.html</code>.</li>
</ul>

<h2>Come convertire Markdown in HTML</h2>
<ol>
    <li>Digita o incolla il Markdown nel riquadro Input, oppure clicca su Apri file.</li>
    <li>Controlla il risultato nell'Anteprima.</li>
    <li>Copia l'HTML o scaricalo.</li>
</ol>

<h2>Guida rapida a Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Titolo</code></td><td><code>&lt;h1&gt;Titolo&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**grassetto**</code></td><td><code>&lt;strong&gt;grassetto&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*corsivo*</code></td><td><code>&lt;em&gt;corsivo&lt;/em&gt;</code></td></tr>
        <tr><td><code>[testo](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;testo&lt;/a&gt;</code></td></tr>
        <tr><td><code>- elemento</code></td><td><code>&lt;ul&gt;&lt;li&gt;elemento&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`codice`</code></td><td><code>&lt;code&gt;codice&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Ti serve il percorso inverso? Usa il <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">convertitore da HTML a Markdown</a>.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
