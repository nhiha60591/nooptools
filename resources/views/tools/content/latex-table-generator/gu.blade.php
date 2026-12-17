{{-- latex-table-generator page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>સ્પ્રેડશીટ માંથી LaTeX ટેબલ બનાવો</h2>
<p>LaTeX tabular હાથથી લખવામાં ampersands ગણવા પડે છે અને ખાસ ચિહ્નોને escape કરવા પડે છે. Excel, Google Sheets અથવા CSV ફાઇલમાંથી તમારા પરિણામો paste કરો અને તમારા પેપર કે થીસિસ માટે તૈયાર ટેબલ મેળવો.</p>

<h2>આનાથી તમે શું કરી શકો?</h2>
<ul>
    <li>સંપૂર્ણ <code>table</code> અને <code>tabular</code> environment બનાવો.</li>
    <li><code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> અને અન્ય વિશેષ અક્ષરોને escape કરો.</li>
    <li>હેડર row ને bold કરો અને borders ઉમેરો, અથવા સાદું રાખો.</li>
    <li>કૉલમને ડાબે, મધ્યમાં કે જમણે align કરો.</li>
</ul>

<h2>કેવી રીતે ઉપયોગ કરવો</h2>
<ol>
    <li>તમારી સ્પ્રેડશીટમાંથી cells copy કરો અને Input pane માં paste કરો.</li>
    <li>Alignment, header અને borders પસંદ કરો.</li>
    <li>LaTeX ને તમારા document માં copy કરો અને caption સંપાદિત કરો.</li>
</ol>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
