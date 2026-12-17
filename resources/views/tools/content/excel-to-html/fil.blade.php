{{-- excel-to-html page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang mga cell ng spreadsheet sa HTML table</h2>
<p>Kopyahin ang isang range mula sa Excel, Google Sheets o Numbers at i-paste dito. Makakakuha ka ng malinis na HTML table na puwede mong ilagay sa page, email o CMS, kasama ang preview kung paano ito lalabas.</p>

<h2>Ano ang magagawa mo sa converter na ito?</h2>
<ul>
    <li>I-paste nang direkta ang mga cell mula sa spreadsheet (tab-separated) o gumamit ng CSV.</li>
    <li>Gamitin ang unang row bilang header na may <code>&lt;th&gt;</code> cells, o i-off ito.</li>
    <li>Panatilihin ang line break sa loob ng cell bilang <code>&lt;br&gt;</code>.</li>
    <li>Ligtas na output: na-e-escape ang mga special character.</li>
</ul>

<h2>Paano i-convert ang Excel sa HTML</h2>
<ol>
    <li>Piliin ang mga cell sa iyong spreadsheet at kopyahin ang mga ito.</li>
    <li>I-paste ang mga ito sa Input pane.</li>
    <li>Piliin kung ang unang row ay header.</li>
    <li>Kopyahin ang HTML o i-download ito bilang file.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
