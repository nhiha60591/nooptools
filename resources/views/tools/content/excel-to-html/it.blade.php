{{-- excel-to-html page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Trasforma le celle di un foglio di calcolo in una tabella HTML</h2>
<p>Copia un intervallo da Excel, Google Fogli o Numbers e incollalo qui. Otterrai una tabella HTML pulita da inserire in una pagina, in un'email o in un CMS, con un'anteprima di come appare.</p>

<h2>Cosa puoi fare con questo convertitore?</h2>
<ul>
    <li>Incolla le celle direttamente da un foglio di calcolo (separate da tabulazione) oppure usa un CSV.</li>
    <li>Usa la prima riga come intestazione con celle <code>&lt;th&gt;</code>, oppure disattivala.</li>
    <li>Mantieni le interruzioni di riga all'interno delle celle come <code>&lt;br&gt;</code>.</li>
    <li>Ottieni un output sicuro: i caratteri speciali vengono sottoposti a escape.</li>
</ul>

<h2>Come convertire Excel in HTML</h2>
<ol>
    <li>Seleziona le celle nel foglio di calcolo e copiale.</li>
    <li>Incollale nel riquadro di input.</li>
    <li>Scegli se la prima riga è un'intestazione.</li>
    <li>Copia l'HTML oppure scaricalo come file.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
