{{-- json-to-toml page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON થી TOML માં રૂપાંતર કરો</h2>
<p>કન્ફિગ ફાઇલ TOML માં જોઈએ છે, પણ ડેટા JSON માં છે? અહીં પેસ્ટ કરો. નેસ્ટેડ ઑબ્જેક્ટ TOML ટેબલ બની જાય છે અને ઑબ્જેક્ટની સૂચિ ટેબલ્સની એરે બની જાય છે.</p>

<h2>આ ટૂલથી તમે શું કરી શકો?</h2>
<ul>
    <li>નેસ્ટેડ ઑબ્જેક્ટને <code>[tables]</code> માં બદલો.</li>
    <li>ઑબ્જેક્ટની સૂચિને <code>[[arrays of tables]]</code> માં બદલો.</li>
    <li>null મૂલ્યો છોડી દો, કારણ કે TOML તેને સપોર્ટ કરતું નથી.</li>
    <li>પરિણામ <code>.toml</code> ફાઇલ તરીકે ડાઉનલોડ કરો.</li>
</ul>

<h2>તેનો ઉપયોગ કેવી રીતે કરવો</h2>
<ol>
    <li>JSON ઑબ્જેક્ટ Input પેનમાં પેસ્ટ કરો.</li>
    <li>TOML આઉટપુટ તપાસો.</li>
    <li>તેને કૉપી કરો અથવા ડાઉનલોડ કરો.</li>
</ol>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
