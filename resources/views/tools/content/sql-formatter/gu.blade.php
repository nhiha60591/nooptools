{{-- sql-formatter page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL ક્વેરી ફોર્મેટ કરો</h2>
<p>તમારા કોડ, ORM લોગ અથવા ધીમી ક્વેરીના રિપોર્ટમાંથી લાંબી, એક જ લાઇનની ક્વેરી પેસ્ટ કરો અને દરેક clause એક લાઇનમાં હોય તેવું સ્વચ્છ SQL મેળવો. વાંચી શકાય તેવું SQL તપાસવું, ડિબગ કરવું અને pull request માં મૂકવું સરળ બને છે.</p>

<h2>આ SQL ફોર્મેટરથી તમે શું કરી શકો છો?</h2>
<ul>
    <li>Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server અથવા Oracle PL/SQL માટે ફોર્મેટ કરો.</li>
    <li>કીવર્ડ્સ UPPERCASE કે lowercase માં લખો, અથવા જેમ લખ્યા હોય તેમ જ રાખો.</li>
    <li>2 સ્પેસ, 4 સ્પેસ અથવા ટેબથી indent કરો.</li>
    <li>સેમીકોલનથી અલગ પાડેલા અનેક statements એકસાથે ફોર્મેટ કરો.</li>
</ul>

<h2>SQL કેવી રીતે ફોર્મેટ કરવું</h2>
<ol>
    <li>તમારું SQL Input pane માં પેસ્ટ કરો, અથવા <code>.sql</code> ફાઇલ લોડ કરવા Open file પર ક્લિક કરો.</li>
    <li>તમારો ડેટાબેઝ જે dialect વાપરે છે, keyword case અને indent પસંદ કરો.</li>
    <li>પરિણામ કોપી કરો અથવા તેને <code>.sql</code> ફાઇલ તરીકે ડાઉનલોડ કરો.</li>
</ol>

<h2>જાણવા જેવું</h2>
<p>ફોર્મેટર ફક્ત whitespace અને keyword case બદલે છે. તે તમારી ક્વેરી ચલાવતું નથી અને કોઈ ડેટાબેઝ સાથે જોડાતું નથી, તેથી ટેબલ કે કૉલમ અસ્તિત્વમાં છે કે નહીં તે કહી શકતું નથી.</p>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
