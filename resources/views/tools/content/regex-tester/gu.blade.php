{{-- regex-tester page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>પેટર્નનો ઉપયોગ કરતા પહેલાં તેને ટેસ્ટ કરો</h2>
<p>રેગ્યુલર એક્સપ્રેશન અને ટેક્સ્ટ લખો અને તરત જ જુઓ કે તે શું મેચ કરે છે. દરેક મેચ હાઇલાઇટ થાય છે અને તેની સ્થિતિ અને ગ્રુપ સાથે યાદીમાં બતાવવામાં આવે છે.</p>

<h2>કેવી રીતે વાપરવું</h2>
<ol>
    <li>પેટર્ન સ્લેશ વગર લખો અને જરૂરી ફ્લેગ્સ ચાલુ કરો.</li>
    <li>શોધવા માટેનો ટેક્સ્ટ પેસ્ટ કરો.</li>
    <li>વૈકલ્પિક રીતે, બદલ્યા પછીનો ટેક્સ્ટ જોવા માટે <strong>આનાથી બદલો</strong> ભરો.</li>
</ol>

<h2>ઝડપી સંદર્ભ</h2>
<table>
    <thead>
        <tr><th>પેટર્ન</th><th>મેચ થાય છે</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>એક અંક</td></tr>
        <tr><td><code>\w</code></td><td>a થી z સુધીનો અક્ષર, અંક અથવા અંડરસ્કોર</td></tr>
        <tr><td><code>\s</code></td><td>સ્પેસ, ટેબ અથવા લાઇન બ્રેક</td></tr>
        <tr><td><code>.</code></td><td>લાઇન બ્રેક સિવાયનો કોઈપણ અક્ષર</td></tr>
        <tr><td><code>a*</code></td><td>શૂન્ય કે તેથી વધુ વખત</td></tr>
        <tr><td><code>a+</code></td><td>એક કે તેથી વધુ વખત</td></tr>
        <tr><td><code>a?</code></td><td>શૂન્ય અથવા એક વખત</td></tr>
        <tr><td><code>[abc]</code></td><td>આમાંથી કોઈ એક અક્ષર</td></tr>
        <tr><td><code>(abc)</code></td><td>એક ગ્રુપ જેને તમે <code>$1</code> તરીકે ફરી વાપરી શકો</td></tr>
        <tr><td><code>^</code> અને <code>$</code></td><td>ટેક્સ્ટની શરૂઆત અને અંત, અથવા m ફ્લેગ સાથે દરેક લાઇનની શરૂઆત અને અંત</td></tr>
    </tbody>
</table>
