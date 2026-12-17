{{-- data-converter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertálás JSON, YAML, XML és CSV között</h2>
<p>Adatokat formátumok között úgy mozgathat, hogy nem kell szkriptet írnia. Alakítsa át egy JSON API-válaszát YAML konfigurációs fájllá, egy CSV-exportot JSON-né az alkalmazásához, vagy egy XML-feedet olyan JSON-né, amellyel már dolgozni tud.</p>

<h2>Mit tehet ezzel a konverterrel?</h2>
<ul>
    <li>Bármely irányban konvertálhat JSON, YAML, XML és CSV formátumok között.</li>
    <li>A Csere gombbal a kimenetet visszateheti bemenetnek, és megfordíthatja az irányt.</li>
    <li>A CSV- és XML-adatokban szereplő számokat és igaz/hamis értékeket valódi számként és logikai értékként kapja meg JSON- és YAML-formátumban.</li>
    <li>Hibás CSV-fájl esetén pontos hibaüzenetet kap a sorszámmal.</li>
    <li>Az eredményt a megfelelő kiterjesztéssel töltheti le.</li>
</ul>

<h2>Így konvertálhat adatokat</h2>
<ol>
    <li>Illessze be az adatait a Bemenet panelbe, vagy kattintson a Fájl megnyitása gombra.</li>
    <li>Válassza ki a Forrás és a Cél formátumot.</li>
    <li>Másolja ki az eredményt, vagy töltse le.</li>
</ol>

<h2>Melyik formátumot válasszam?</h2>
<table>
    <thead><tr><th>Formátum</th><th>Legjobb</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API-khoz és webalkalmazásokhoz</td></tr>
        <tr><td>YAML</td><td>Emberek által szerkesztett konfigurációs fájlok, például Docker Compose, Kubernetes és CI-folyamatok</td></tr>
        <tr><td>XML</td><td>Régebbi API-k, feedek és attribútumokat tartalmazó dokumentumok</td></tr>
        <tr><td>CSV</td><td>Táblázatokhoz, például Excelben és Google Táblázatokban</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
