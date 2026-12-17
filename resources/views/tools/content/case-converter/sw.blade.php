{{-- case-converter page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Badilisha mitindo ya majina ya herufi</h2>
<p>Badilisha majina ya vigeu, safu na funguo kwa sekunde chache. Bandika jina moja kwa kila mstari kisha ubadilishe zote kuwa camelCase, snake_case, kebab-case au mtindo mwingine. Kigeuzi kinagawanya maneno kwa usahihi hata katika maandishi yaliyochanganywa kama <code>getUserByID</code> au <code>HTTP response</code>.</p>

<h2>Unaweza kufanya nini na Kigeuzi cha Herufi hiki?</h2>
<ul>
    <li>Geuza kuwa camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, herufi ndogo au HERUFI KUBWA.</li>
    <li>Geuza orodha nzima mara moja: kila mstari unabadilishwa peke yake.</li>
    <li>Tumia lugha yoyote, ikiwemo herufi zenye alama za lafudhi.</li>
</ul>

<h2>Jinsi ya kubadilisha mtindo wa herufi</h2>
<ol>
    <li>Bandika maandishi yako kwenye kidirisha cha Ingizo, jina moja kwa kila mstari.</li>
    <li>Chagua mtindo wa herufi.</li>
    <li>Nakili matokeo.</li>
</ol>

<h2>Muhtasari wa mitindo ya majina</h2>
<table>
    <thead><tr><th>Mtindo</th><th>Mfano</th><th>Hutumika zaidi katika</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Vigeu vya JavaScript na Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Majina ya madarasa na vipengele</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby na safu za hifadhidata</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, madarasa ya CSS na majina ya faili</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Thamani za kudumu na vigeu vya mazingira</td></tr>
    </tbody>
</table>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />
