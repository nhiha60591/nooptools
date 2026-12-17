{{-- markdown-table-generator page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>સ્પ્રેડશીટમાંથી Markdown tables બનાવો</h2>
<p>હાથે Markdown tables લખવામાં સમય લાગે છે અને ભૂલો થવાની શક્યતા રહે છે. Excel અથવા Google Sheets માંથી cells copy કરો, અહીં paste કરો, અને સાદા ટેક્સ્ટમાં સરસ રીતે ગોઠવાયેલું અને GitHub પર યોગ્ય રીતે દેખાતું table મેળવો.</p>

<h2>આ tool વડે તમે શું કરી શકો?</h2>
<ul>
    <li>સ્પ્રેડશીટ cells અથવા CSV paste કરો.</li>
    <li>સાદા ટેક્સ્ટમાં પણ table સારી રીતે વાંચી શકાય તે માટે કૉલમોમાં padding ઉમેરો.</li>
    <li>કૉલમોને ડાબે, વચ્ચે અથવા જમણે ગોઠવો.</li>
    <li>cells ની અંદરના <code>|</code> અક્ષરોને escape કરો.</li>
</ul>

<h2>તેનો ઉપયોગ કેવી રીતે કરવો</h2>
<ol>
    <li>તમારી સ્પ્રેડશીટમાંથી cells copy કરો અને Input pane માં paste કરો.</li>
    <li>ગોઠવણી (alignment) પસંદ કરો અને પહેલી row header છે કે નહીં તે નક્કી કરો.</li>
    <li>Markdown ને તમારી README, issue અથવા નોંધમાં copy કરો.</li>
</ol>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
