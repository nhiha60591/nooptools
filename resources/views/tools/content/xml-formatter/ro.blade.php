{{-- xml-formatter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatează și validează XML</h2>
<p>Transformă un XML scris pe o singură linie într-un arbore indentat clar. Folosește-l pentru răspunsuri API, mesaje SOAP, sitemap-uri, fluxuri RSS, layout-uri Android sau fișiere Maven.</p>

<h2>Ce poți face cu acest formatator XML?</h2>
<ul>
    <li>Indentează elementele imbricate cu 2 spații, 4 spații sau tab-uri.</li>
    <li>Păstrează elementele scurte, cum ar fi <code>&lt;name&gt;Ada&lt;/name&gt;</code>, pe o singură linie.</li>
    <li>Păstrează comentariile, secțiunile CDATA și declarația XML.</li>
    <li>Verifică dacă XML-ul este bine format. Erorile afișează linia și coloana.</li>
    <li>Descarcă rezultatul ca fișier <code>.xml</code>.</li>
</ul>

<h2>Cum formatezi XML</h2>
<ol>
    <li>Lipește XML-ul în panoul Intrare sau apasă Deschide fișier.</li>
    <li>Alege indentarea.</li>
    <li>Copiază XML-ul formatat sau descarcă-l.</li>
</ol>

<h2>XML bine format, pe scurt</h2>
<p>XML-ul bine format are exact un element rădăcină, închide fiecare etichetă, imbricează etichetele fără să se suprapună și pune valorile atributelor între ghilimele. Caracterele <code>&lt;</code> și <code>&amp;</code> trebuie scrise ca <code>&amp;lt;</code> și <code>&amp;amp;</code> în interiorul textului.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
