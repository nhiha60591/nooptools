{{-- xml-viewer page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tuklasin ang XML bilang puno</h2>
<p>Mahirap basahin ang malalaking XML file, gaya ng feed, SOAP response, at config file, kung teksto lang ang titingnan. I-paste ang mga ito rito para mabasa ang mga elemento bilang puno, maghanap ng anumang tag, attribute o value, at makopya ang landas ng isang node.</p>

<h2>Ano ang magagawa mo sa XML viewer na ito?</h2>
<ul>
    <li>Buksan at isara ang mga elemento, o palawakin at tiklupin ang lahat nang sabay.</li>
    <li>Makita ang mga attribute bilang <code>@name</code> na key sa tabi ng mga child element.</li>
    <li>Maghanap ng mga tag, attribute at teksto. Naka-highlight at ipinapakita ang mga tugma.</li>
    <li>I-click ang isang node para makopya ang landas nito, gaya ng <code>$.catalog.book[0].title</code>.</li>
    <li>Kopyahin o i-download ang XML na maayos ang indentation. Ipinapakita ng mga error ang linya at column.</li>
</ul>

<h2>Paano tingnan ang XML</h2>
<ol>
    <li>I-paste ang XML sa Input pane, o i-click ang Open file.</li>
    <li>I-browse ang puno sa kanan at buksan ang mga node na kailangan mo.</li>
    <li>Maghanap ng tag o value, o i-click ang isang row para makita ang landas nito.</li>
    <li>Kopyahin o i-download ang na-format na XML.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
