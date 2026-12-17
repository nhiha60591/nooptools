{{-- xml-viewer page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Esplora XML come albero</h2>
<p>I file XML di grandi dimensioni, come feed, risposte SOAP e file di configurazione, sono difficili da leggere come testo. Incollali qui per sfogliare gli elementi come albero, cercare qualsiasi tag, attributo o valore e copiare il percorso di un nodo.</p>

<h2>Cosa puoi fare con questo visualizzatore XML?</h2>
<ul>
    <li>Aprire e chiudere gli elementi, oppure espandere e comprimere tutto in una volta.</li>
    <li>Vedere gli attributi come chiavi <code>@name</code> accanto agli elementi figli.</li>
    <li>Cercare tag, attributi e testo. Le corrispondenze vengono evidenziate e mostrate.</li>
    <li>Fare clic su un nodo per copiare il suo percorso, ad esempio <code>$.catalog.book[0].title</code>.</li>
    <li>Copiare o scaricare l'XML, indentato in modo ordinato. Gli errori mostrano riga e colonna.</li>
</ul>

<h2>Come visualizzare un XML</h2>
<ol>
    <li>Incolla l'XML nel riquadro Input, oppure fai clic su Apri file.</li>
    <li>Sfoglia l'albero a destra e apri i nodi che ti servono.</li>
    <li>Cerca un tag o un valore, oppure fai clic su una riga per vederne il percorso.</li>
    <li>Copia o scarica l'XML formattato.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
