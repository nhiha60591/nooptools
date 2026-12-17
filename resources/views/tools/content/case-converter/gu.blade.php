{{-- case-converter page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>વિવિધ નેમિંગ કેસમાં ટેક્સ્ટ કન્વર્ટ કરો</h2>
<p>વેરિએબલ, કૉલમ અને કી સેકન્ડોમાં નામ બદલો. દરેક લાઇનમાં એક નામ પેસ્ટ કરો અને તે બધાને camelCase, snake_case, kebab-case અથવા બીજા કેસમાં કન્વર્ટ કરો. આ કન્વર્ટર <code>getUserByID</code> અથવા <code>HTTP response</code> જેવા મિશ્ર ઇનપુટમાં પણ શબ્દોને યોગ્ય રીતે અલગ પાડે છે.</p>

<h2>આ કેસ કન્વર્ટર સાથે તમે શું કરી શકો છો?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase અથવા UPPERCASEમાં કન્વર્ટ કરો.</li>
    <li>આખી યાદી એકસાથે કન્વર્ટ કરો: દરેક લાઇન અલગથી કન્વર્ટ થાય છે.</li>
    <li>કોઈપણ ભાષા વાપરો, ઉચ્ચારવાળા અક્ષરો સહિત.</li>
</ul>

<h2>કેસ કેવી રીતે કન્વર્ટ કરવો</h2>
<ol>
    <li>Input પેનમાં તમારો ટેક્સ્ટ પેસ્ટ કરો, દરેક લાઇનમાં એક નામ.</li>
    <li>કેસ પસંદ કરો.</li>
    <li>પરિણામ કૉપી કરો.</li>
</ol>

<h2>નેમિંગ કેસ એક નજરમાં</h2>
<table>
    <thead><tr><th>કેસ</th><th>ઉદાહરણ</th><th>ક્યાં સામાન્ય છે</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript અને Java વેરિએબલ</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ક્લાસ અને કમ્પોનન્ટના નામ</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby અને ડેટાબેઝ કૉલમ</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS ક્લાસ અને ફાઇલ નામ</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>કોન્સ્ટન્ટ અને એન્વાયર્નમેન્ટ વેરિએબલ</td></tr>
    </tbody>
</table>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
