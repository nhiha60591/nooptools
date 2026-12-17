{{-- data-converter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește între JSON, YAML, XML și CSV</h2>
<p>Mută datele între formate fără să scrii un script. Transformă un răspuns JSON de la un API într-un YAML pentru un fișier de configurare, un export CSV într-un JSON pentru aplicația ta sau un flux XML într-un JSON cu care poți lucra.</p>

<h2>Ce poți face cu acest convertor?</h2>
<ul>
    <li>Convertește în orice direcție între JSON, YAML, XML și CSV.</li>
    <li>Apasă Inversează pentru a transforma rezultatul înapoi în date de intrare și a inversa direcția.</li>
    <li>Obține numerele și valorile adevărat/fals din CSV și XML ca numere și valori booleene reale în JSON și YAML.</li>
    <li>Vezi o eroare clară, cu numărul rândului, când un fișier CSV este malformat.</li>
    <li>Descarcă rezultatul cu extensia potrivită.</li>
</ul>

<h2>Cum convertești datele</h2>
<ol>
    <li>Lipește datele în panoul Date de intrare sau apasă Deschide fișier.</li>
    <li>Alege formatele Din și În.</li>
    <li>Copiază rezultatul sau descarcă-l.</li>
</ol>

<h2>Ce format ar trebui să folosesc?</h2>
<table>
    <thead><tr><th>Format</th><th>Cel mai potrivit pentru</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API-uri și aplicații web</td></tr>
        <tr><td>YAML</td><td>Fișiere de configurare editate de oameni, precum Docker Compose, Kubernetes și pipeline-uri CI</td></tr>
        <tr><td>XML</td><td>API-uri mai vechi, fluxuri și documente cu atribute</td></tr>
        <tr><td>CSV</td><td>Tabele pentru foi de calcul precum Excel și Google Sheets</td></tr>
    </tbody>
</table>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
