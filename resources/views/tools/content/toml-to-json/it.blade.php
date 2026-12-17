{{-- toml-to-json page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti TOML in JSON</h2>
<p>Leggi una configurazione TOML da codice che accetta solo JSON, oppure analizza un Cargo.toml o un pyproject.toml come dati semplici. Incolla il TOML e ottieni il JSON formattato.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Convertire tabelle, tabelle annidate e array di tabelle.</li>
    <li>Trasformare date e orari TOML in stringhe ISO 8601.</li>
    <li>Vedere gli errori con la riga e la colonna.</li>
    <li>Scegliere 2 spazi, 4 spazi o tabulazioni per il JSON.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Incolla il TOML nel riquadro Input, oppure apri un file <code>.toml</code>.</li>
    <li>Scegli il rientro.</li>
    <li>Copia il JSON o scaricalo.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
