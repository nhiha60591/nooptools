{{-- case-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert text between naming cases</h2>
<p>Rename variables, columns and keys in seconds. Paste one name per line and convert them all to camelCase, snake_case, kebab-case or another case. The converter splits words correctly even in mixed input such as <code>getUserByID</code> or <code>HTTP response</code>.</p>

<h2>What can you do with this case converter?</h2>
<ul>
    <li>Convert to camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase or UPPERCASE.</li>
    <li>Convert a whole list at once: each line is converted separately.</li>
    <li>Use any language, including accented letters.</li>
</ul>

<h2>How to convert case</h2>
<ol>
    <li>Paste your text into the Input pane, one name per line.</li>
    <li>Choose the case.</li>
    <li>Copy the result.</li>
</ol>

<h2>Naming cases at a glance</h2>
<table>
    <thead><tr><th>Case</th><th>Example</th><th>Common in</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript and Java variables</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Class and component names</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby and database columns</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLs, CSS classes and file names</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constants and environment variables</td></tr>
    </tbody>
</table>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
