{{-- case-converter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera text mellan namngivningsstilar</h2>
<p>Byt namn på variabler, kolumner och nycklar på några sekunder. Klistra in ett namn per rad och konvertera alla till camelCase, snake_case, kebab-case eller någon annan stil. Versalomvandlaren delar upp orden korrekt även i blandad inmatning som <code>getUserByID</code> eller <code>HTTP response</code>.</p>

<h2>Vad kan du göra med versalomvandlaren?</h2>
<ul>
    <li>Konvertera till camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, gemener eller VERSALER.</li>
    <li>Konvertera en hel lista på en gång: varje rad konverteras separat.</li>
    <li>Använd vilket språk som helst, inklusive bokstäver med accenter.</li>
</ul>

<h2>Så här konverterar du versaler och gemener</h2>
<ol>
    <li>Klistra in din text i rutan Indata, ett namn per rad.</li>
    <li>Välj stil.</li>
    <li>Kopiera resultatet.</li>
</ol>

<h2>Namngivningsstilar i korthet</h2>
<table>
    <thead><tr><th>Stil</th><th>Exempel</th><th>Vanlig i</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variabler i JavaScript och Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Klass- och komponentnamn</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby och databaskolumner</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL:er, CSS-klasser och filnamn</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Konstanter och miljövariabler</td></tr>
    </tbody>
</table>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
