{{-- json-multiline-string page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ilagay ang multi-line na teksto sa loob ng JSON</h2>
<p>Madalas kailangang ilagay ang mga template, SQL query, katawan ng email at prompt sa loob ng JSON value. Hindi pinapayagan ng JSON ang line break sa loob ng string, kaya kailangan itong i-escape. I-paste lang ang teksto at makakakuha ka ng balidong JSON string.</p>

<h2>Ano ang magagawa mo dito?</h2>
<ul>
    <li>I-escape ang line break, tab, quotes at backslash.</li>
    <li>Piliin kung ilalagay o hindi sa loob ng quotes ang resulta.</li>
    <li>I-decode ang JSON string pabalik sa mababasang teksto.</li>
    <li>Mananatili ang anumang wika at emoji gaya ng orihinal.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>I-paste ang iyong teksto sa Input pane.</li>
    <li>Piliin ang Encode o Decode.</li>
    <li>Kopyahin ang resulta sa iyong JSON.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
