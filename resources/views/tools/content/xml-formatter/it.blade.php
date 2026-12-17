{{-- xml-formatter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatta e valida XML</h2>
<p>Trasforma un XML su una sola riga in un albero ben indentato. Usalo per risposte API, messaggi SOAP, sitemap, feed RSS, layout Android o file Maven.</p>

<h2>Cosa puoi fare con questo formattatore XML?</h2>
<ul>
    <li>Indenta gli elementi annidati con 2 spazi, 4 spazi o tabulazioni.</li>
    <li>Mantieni su una sola riga gli elementi brevi come <code>&lt;name&gt;Ada&lt;/name&gt;</code>.</li>
    <li>Conserva commenti, sezioni CDATA e la dichiarazione XML.</li>
    <li>Verifica che l'XML sia ben formato. Gli errori mostrano riga e colonna.</li>
    <li>Scarica il risultato come file <code>.xml</code>.</li>
</ul>

<h2>Come formattare XML</h2>
<ol>
    <li>Incolla il tuo XML nel riquadro Input, oppure clicca su Apri file.</li>
    <li>Scegli l'indentazione.</li>
    <li>Copia l'XML formattato oppure scaricalo.</li>
</ol>

<h2>XML ben formato in breve</h2>
<p>Un XML ben formato ha esattamente un elemento radice, chiude ogni tag, annida i tag senza sovrapporli e racchiude i valori degli attributi tra virgolette. I caratteri <code>&lt;</code> e <code>&amp;</code> devono essere scritti come <code>&amp;lt;</code> e <code>&amp;amp;</code> all'interno del testo.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
