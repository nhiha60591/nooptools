{{-- case-converter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hoofdletters omzetten tussen naamgevingsstijlen</h2>
<p>Hernoem variabelen, kolommen en sleutels in een paar seconden. Plak per regel één naam en zet ze allemaal om naar camelCase, snake_case, kebab-case of een andere stijl. De converter splitst woorden correct, ook in gemengde invoer zoals <code>getUserByID</code> of <code>HTTP response</code>.</p>

<h2>Wat kun je met deze hoofdletterconverter doen?</h2>
<ul>
    <li>Omzetten naar camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, kleine letters of HOOFDLETTERS.</li>
    <li>Een hele lijst tegelijk omzetten: elke regel wordt afzonderlijk omgezet.</li>
    <li>Elke taal gebruiken, inclusief letters met accenten.</li>
</ul>

<h2>Hoe zet je hoofdletters om</h2>
<ol>
    <li>Plak je tekst in het invoerveld, één naam per regel.</li>
    <li>Kies de stijl.</li>
    <li>Kopieer het resultaat.</li>
</ol>

<h2>Naamgevingsstijlen in één oogopslag</h2>
<table>
    <thead><tr><th>Stijl</th><th>Voorbeeld</th><th>Gebruikelijk in</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variabelen in JavaScript en Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Namen van klassen en componenten</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby en databasekolommen</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL's, CSS-klassen en bestandsnamen</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constanten en omgevingsvariabelen</td></tr>
    </tbody>
</table>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
