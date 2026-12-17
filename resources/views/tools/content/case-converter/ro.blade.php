{{-- case-converter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește textul între convențiile de denumire</h2>
<p>Redenumește variabile, coloane și chei în câteva secunde. Lipește câte un nume pe fiecare linie și convertește-le pe toate în camelCase, snake_case, kebab-case sau alt format. Convertorul separă corect cuvintele chiar și în text amestecat, cum ar fi <code>getUserByID</code> sau <code>HTTP response</code>.</p>

<h2>Ce poți face cu acest convertor de litere?</h2>
<ul>
    <li>Convertește în camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, litere mici sau MAJUSCULE.</li>
    <li>Convertește o listă întreagă dintr-o dată: fiecare linie este convertită separat.</li>
    <li>Folosește orice limbă, inclusiv litere cu diacritice.</li>
</ul>

<h2>Cum convertești literele</h2>
<ol>
    <li>Lipește textul în panoul Intrare, câte un nume pe linie.</li>
    <li>Alege convenția de scriere.</li>
    <li>Copiază rezultatul.</li>
</ol>

<h2>Convențiile de denumire pe scurt</h2>
<table>
    <thead><tr><th>Convenție</th><th>Exemplu</th><th>Folosită în</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variabile în JavaScript și Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Nume de clase și componente</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby și coloane de baze de date</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL-uri, clase CSS și nume de fișiere</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constante și variabile de mediu</td></tr>
    </tbody>
</table>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
