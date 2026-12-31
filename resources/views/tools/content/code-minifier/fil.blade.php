{{-- code-minifier page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mas maliliit na file, mas mabilis na page</h2>
<p>Nakakatulong ang mga komento at indentation para mabasa ng mga tao ang code, pero hindi ito kailangan ng mga browser. Kapag inalis ang mga ito, lumiliit ang mga file, kaya mas kaunti ang dina-download.</p>

<h2>Paano paliitin ang code</h2>
<ol>
    <li>Piliin ang HTML, CSS o JavaScript.</li>
    <li>I-paste ang iyong code o magbukas ng file.</li>
    <li>Kopyahin o i-download ang resulta. Makikita ang mga laki sa ilalim ng bawat pane.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

<h2>Ano ang pinapanatili</h2>
<ul>
    <li>Ang text sa loob ng <code>&lt;pre&gt;</code> at <code>&lt;textarea&gt;</code>, kung saan nakikita ang mga espasyo</li>
    <li>Mga komento ng lisensya na nagsisimula sa <code>/*!</code></li>
    <li>Mga style at script sa loob ng isang HTML page, na pinaliliit din</li>
</ul>
