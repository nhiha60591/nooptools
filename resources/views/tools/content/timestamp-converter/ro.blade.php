{{-- timestamp-converter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește marcajele de timp Unix și datele</h2>
<p>Un marcaj de timp Unix numără secundele care au trecut de la 1 ianuarie 1970, ora 00:00 UTC. Jurnalele, bazele de date și API-urile îl folosesc pentru că este scurt și nu depinde de fusul orar. Acest instrument transformă un marcaj de timp într-o dată ușor de citit și o dată înapoi într-un marcaj de timp.</p>

<h2>Ce poți face cu acest convertor?</h2>
<ul>
    <li>Lipește secunde Unix, milisecunde Unix sau o dată precum <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Veziimediat ora în secunde, milisecunde, ISO 8601, UTC și în propriul fus orar.</li>
    <li>Vezi cât timp a trecut de la momentul respectiv sau cât mai este până la el.</li>
</ul>

<h2>Cum convertești un marcaj de timp</h2>
<ol>
    <li>Lipește un marcaj de timp sau o dată în panoul Intrare. Apasă pe Exemplu ca să încerci unul.</li>
    <li>Citește fiecare format din panoul Ieșire și copiază-l pe cel de care ai nevoie.</li>
</ol>

<h2>Formate de marcaj de timp</h2>
<table>
    <thead><tr><th>Format</th><th>Exemplu</th><th>Folosit de</th></tr></thead>
    <tbody>
        <tr><td>Secunde Unix (10 cifre)</td><td><code>1767225600</code></td><td>Majoritatea bazelor de date, PHP, Python, JWT</td></tr>
        <tr><td>Milisecunde Unix (13 cifre)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API-uri JSON</td></tr>
    </tbody>
</table>
