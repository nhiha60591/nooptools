{{-- html-to-markdown page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti HTML in Markdown</h2>
<p>Questo convertitore trasforma l'HTML in Markdown leggibile. Incolla una pagina web, un modello di email o un export da un CMS e ottieni Markdown da inserire in un README, in un generatore di siti statici come Hugo o Jekyll, in una wiki o in un sito di documentazione.</p>

<h2>Cosa puoi fare con questo convertitore?</h2>
<ul>
    <li>Convertire titoli, paragrafi, grassetto, corsivo, link, immagini, citazioni e blocchi di codice.</li>
    <li>Mantenere elenchi puntati e numerati annidati, con il rientro corretto.</li>
    <li>Scegliere CommonMark o GitHub Flavored Markdown (GFM). GFM aggiunge tabelle, barrato ed elenchi di attività.</li>
    <li>Aprire un file .html dal computer, quindi copiare il risultato o scaricarlo come file .md.</li>
    <li>Usarlo su Windows, macOS, Linux, Android e iOS con qualsiasi browser moderno.</li>
</ul>

<h2>Come convertire HTML in Markdown</h2>
<ol>
    <li>Incolla il tuo HTML nel riquadro Input oppure clicca su Apri file per caricare un file .html.</li>
    <li>Scegli una variante di Markdown: GitHub Flavored per tabelle ed elenchi di attività, CommonMark per lo standard rigoroso.</li>
    <li>Il Markdown appare nel riquadro Output mentre digiti.</li>
    <li>Clicca su Copia per copiarlo oppure su Scarica per salvarlo come file .md.</li>
</ol>

<h2>Come funziona?</h2>
<p>Il tuo HTML viene analizzato dal parser HTML del tuo browser, lo stesso che visualizza le pagine web, quindi anche un markup disordinato o incompleto viene letto come lo leggerebbe un browser. Script, stili e moduli vengono ignorati, e nulla viene mai eseguito o scaricato.</p>
<p>La conversione avviene interamente sul tuo dispositivo. Il tuo HTML non viene mai caricato sui nostri server.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
