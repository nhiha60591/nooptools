{{-- case-converter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang teksto sa iba't ibang naming case</h2>
<p>Palitan ang pangalan ng mga variable, column at key sa loob ng ilang segundo. Ilagay ang isang pangalan sa bawat linya at i-convert ang lahat sa camelCase, snake_case, kebab-case o ibang case. Tama ang paghahati ng converter sa mga salita kahit sa halo-halong input tulad ng <code>getUserByID</code> o <code>HTTP response</code>.</p>

<h2>Ano ang magagawa ng case converter na ito?</h2>
<ul>
    <li>I-convert sa camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase o UPPERCASE.</li>
    <li>I-convert ang buong listahan nang sabay-sabay: hiwalay na iko-convert ang bawat linya.</li>
    <li>Gamitin ang anumang wika, kasama ang mga may tuldik na letra.</li>
</ul>

<h2>Paano mag-convert ng case</h2>
<ol>
    <li>I-paste ang iyong teksto sa Input pane, isang pangalan sa bawat linya.</li>
    <li>Piliin ang case.</li>
    <li>Kopyahin ang resulta.</li>
</ol>

<h2>Mabilisang sulyap sa mga naming case</h2>
<table>
    <thead><tr><th>Case</th><th>Halimbawa</th><th>Karaniwang gamit sa</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Mga variable sa JavaScript at Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Mga pangalan ng class at component</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby at mga column ng database</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS class at mga pangalan ng file</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Mga constant at environment variable</td></tr>
    </tbody>
</table>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
