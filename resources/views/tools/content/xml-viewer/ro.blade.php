{{-- xml-viewer page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explorează XML ca arbore</h2>
<p>Fișierele XML mari, precum feed-urile, răspunsurile SOAP și fișierele de configurare, sunt greu de citit ca text. Lipește-le aici pentru a parcurge elementele ca un arbore, a căuta orice etichetă, atribut sau valoare și a copia calea către un nod.</p>

<h2>Ce poți face cu acest vizualizator XML?</h2>
<ul>
    <li>Deschide și închide elementele sau extinde și restrânge totul deodată.</li>
    <li>Vezi atributele ca chei <code>@name</code>, lângă elementele copil.</li>
    <li>Caută etichete, atribute și text. Potrivirile sunt evidențiate și afișate.</li>
    <li>Fă clic pe un nod pentru a copia calea acestuia, de exemplu <code>$.catalog.book[0].title</code>.</li>
    <li>Copiază sau descarcă XML-ul, indentat ordonat. Erorile afișează linia și coloana.</li>
</ul>

<h2>Cum vizualizezi XML</h2>
<ol>
    <li>Lipește XML-ul în panoul de intrare sau fă clic pe Deschide fișier.</li>
    <li>Parcurge arborele din dreapta și deschide nodurile de care ai nevoie.</li>
    <li>Caută o etichetă sau o valoare ori fă clic pe un rând pentru a vedea calea acestuia.</li>
    <li>Copiază sau descarcă XML-ul formatat.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
