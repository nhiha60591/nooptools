{{-- case-converter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti il testo tra stili di nomenclatura</h2>
<p>Rinomina variabili, colonne e chiavi in pochi secondi. Incolla un nome per riga e convertili tutti in camelCase, snake_case, kebab-case o in un altro stile. Il convertitore separa correttamente le parole anche in input misti come <code>getUserByID</code> o <code>HTTP response</code>.</p>

<h2>Cosa puoi fare con questo convertitore maiuscole/minuscole?</h2>
<ul>
    <li>Convertire in camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, minuscolo o MAIUSCOLO.</li>
    <li>Convertire un intero elenco in una sola volta: ogni riga viene convertita separatamente.</li>
    <li>Usare qualsiasi lingua, comprese le lettere accentate.</li>
</ul>

<h2>Come convertire le maiuscole e le minuscole</h2>
<ol>
    <li>Incolla il testo nel riquadro Input, un nome per riga.</li>
    <li>Scegli lo stile.</li>
    <li>Copia il risultato.</li>
</ol>

<h2>Gli stili di nomenclatura in breve</h2>
<table>
    <thead><tr><th>Stile</th><th>Esempio</th><th>Usato comunemente in</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variabili JavaScript e Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Nomi di classi e componenti</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby e colonne di database</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, classi CSS e nomi di file</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Costanti e variabili d'ambiente</td></tr>
    </tbody>
</table>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
