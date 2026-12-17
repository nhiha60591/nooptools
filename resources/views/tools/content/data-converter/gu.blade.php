{{-- data-converter page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML અને CSV વચ્ચે રૂપાંતર કરો</h2>
<p>સ્ક્રિપ્ટ લખ્યા વિના ફોર્મેટ્સ વચ્ચે ડેટા ખસેડો. ગોઠવણી ફાઇલ માટે JSON API પ્રતિસાદને YAML માં, તમારી ઍપ માટે CSV નિકાસને JSON માં, અથવા કામ કરી શકાય તેવા JSON માં XML ફીડ ફેરવો.</p>

<h2>આ કન્વર્ટરથી તમે શું કરી શકો?</h2>
<ul>
    <li>JSON, YAML, XML અને CSV વચ્ચે કોઈપણ દિશામાં રૂપાંતર કરો.</li>
    <li>આઉટપુટને ફરી ઇનપુટ બનાવવા અને દિશા ઉલટાવવા માટે Swap પર ક્લિક કરો.</li>
    <li>CSV અને XML માંથી સંખ્યાઓ અને true/false મૂલ્યોને JSON અને YAML માં વાસ્તવિક સંખ્યાઓ અને બૂલિયન તરીકે મેળવો.</li>
    <li>CSV ફાઇલ ખોટી હોય ત્યારે પંક્તિ નંબર સાથે સ્પષ્ટ ભૂલ જુઓ.</li>
    <li>યોગ્ય એક્સ્ટેન્શન સાથે પરિણામ ડાઉનલોડ કરો.</li>
</ul>

<h2>ડેટાનું રૂપાંતર કેવી રીતે કરશો</h2>
<ol>
    <li>તમારો ડેટા Input પેનમાં પેસ્ટ કરો, અથવા Open file પર ક્લિક કરો.</li>
    <li>From અને To ફોર્મેટ પસંદ કરો.</li>
    <li>પરિણામ કૉપી કરો અથવા ડાઉનલોડ કરો.</li>
</ol>

<h2>મારે કયું ફોર્મેટ વાપરવું જોઈએ?</h2>
<table>
    <thead><tr><th>ફોર્મેટ</th><th>સૌથી વધુ ઉપયોગી</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API અને વેબ ઍપ</td></tr>
        <tr><td>YAML</td><td>લોકો દ્વારા સંપાદિત થતી ગોઠવણી ફાઇલો, જેમ કે Docker Compose, Kubernetes અને CI pipelines</td></tr>
        <tr><td>XML</td><td>જૂના API, ફીડ અને એટ્રિબ્યુટ ધરાવતા દસ્તાવેજો</td></tr>
        <tr><td>CSV</td><td>Excel અને Google Sheets જેવી સ્પ્રેડશીટ માટેના ટેબલ</td></tr>
    </tbody>
</table>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
