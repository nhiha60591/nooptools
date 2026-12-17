{{-- data-converter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converteer tussen JSON, YAML, XML en CSV</h2>
<p>Zet gegevens om tussen formaten zonder een script te schrijven. Maak van een JSON-API-respons een YAML-configuratiebestand, van een CSV-export een JSON-bestand voor je app, of van een XML-feed een JSON-bestand waarmee je verder kunt werken.</p>

<h2>Wat kun je met deze converter doen?</h2>
<ul>
    <li>Converteer in elke richting tussen JSON, YAML, XML en CSV.</li>
    <li>Klik op Omwisselen om de uitvoer weer tot invoer te maken en de richting om te keren.</li>
    <li>Krijg getallen en waar/onwaar-waarden uit CSV en XML als echte getallen en booleans in JSON en YAML.</li>
    <li>Zie een duidelijke foutmelding met het rijnummer wanneer een CSV-bestand onjuist is opgemaakt.</li>
    <li>Download het resultaat met de juiste extensie.</li>
</ul>

<h2>Gegevens converteren</h2>
<ol>
    <li>Plak je gegevens in het invoervenster, of klik op Bestand openen.</li>
    <li>Kies het Van- en Naar-formaat.</li>
    <li>Kopieer het resultaat of download het.</li>
</ol>

<h2>Welk formaat moet ik gebruiken?</h2>
<table>
    <thead><tr><th>Formaat</th><th>Het best geschikt voor</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API's en webapps</td></tr>
        <tr><td>YAML</td><td>Configuratiebestanden die mensen bewerken, zoals Docker Compose, Kubernetes en CI-pipelines</td></tr>
        <tr><td>XML</td><td>Oudere API's, feeds en documenten met attributen</td></tr>
        <tr><td>CSV</td><td>Tabellen voor spreadsheets zoals Excel en Google Sheets</td></tr>
    </tbody>
</table>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
