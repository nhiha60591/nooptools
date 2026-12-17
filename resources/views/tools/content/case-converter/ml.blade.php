{{-- case-converter page content (ml). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>നാമകരണ രീതികൾ (naming cases) ഉപയോഗിച്ച് ടെക്സ്റ്റ് മാറ്റുക</h2>
<p>വേരിയബിളുകൾ, കോളങ്ങൾ, കീകൾ എന്നിവയുടെ പേരുകൾ സെക്കൻഡുകൾക്കുള്ളിൽ മാറ്റുക. ഓരോ വരിയിലും ഒരു പേര് വീതം ഒട്ടിച്ച് എല്ലാം camelCase, snake_case, kebab-case അല്ലെങ്കിൽ മറ്റൊരു രീതിയിലേക്ക് മാറ്റുക. <code>getUserByID</code> അല്ലെങ്കിൽ <code>HTTP response</code> പോലുള്ള മിശ്രിത ഇൻപുട്ടിലും കൺവെർട്ടർ വാക്കുകളെ ശരിയായി വേർതിരിക്കുന്നു.</p>

<h2>ഈ കേസ് കൺവെർട്ടർ ഉപയോഗിച്ച് എന്തൊക്കെ ചെയ്യാം?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase അല്ലെങ്കിൽ UPPERCASE എന്നിവയിലേക്ക് മാറ്റുക.</li>
    <li>ഒരു മുഴുവൻ പട്ടികയും ഒരുമിച്ച് മാറ്റുക: ഓരോ വരിയും പ്രത്യേകം മാറ്റപ്പെടുന്നു.</li>
    <li>ഉച്ചാരണ ചിഹ്നങ്ങളുള്ള അക്ഷരങ്ങൾ ഉൾപ്പെടെ ഏത് ഭാഷയും ഉപയോഗിക്കാം.</li>
</ul>

<h2>കേസ് മാറ്റുന്ന വിധം</h2>
<ol>
    <li>നിങ്ങളുടെ ടെക്സ്റ്റ് ഇൻപുട്ട് പാനിൽ ഒട്ടിക്കുക, ഓരോ വരിയിലും ഒരു പേര് വീതം.</li>
    <li>കേസ് തിരഞ്ഞെടുക്കുക.</li>
    <li>ഫലം പകർത്തുക.</li>
</ol>

<h2>നാമകരണ രീതികൾ ഒറ്റനോട്ടത്തിൽ</h2>
<table>
    <thead><tr><th>രീതി</th><th>ഉദാഹരണം</th><th>സാധാരണമായി ഉപയോഗിക്കുന്നത്</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript, Java വേരിയബിളുകൾ</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ക്ലാസ്, കമ്പോണന്റ് പേരുകൾ</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby, ഡാറ്റാബേസ് കോളങ്ങൾ</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL-കൾ, CSS ക്ലാസുകൾ, ഫയൽ പേരുകൾ</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>സ്ഥിരാങ്കങ്ങളും എൻവയോൺമെന്റ് വേരിയബിളുകളും</td></tr>
    </tbody>
</table>

<h2>ഉദാഹരണം</h2>
<x-tool-example :tool="$tool" />
