{{-- markdown-table-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gumawa ng Markdown table mula sa spreadsheet</h2>
<p>Nakakabagot at madaling magkamali kung isusulat nang kamay ang mga Markdown table. Kopyahin ang mga cell mula sa Excel o Google Sheets, i-paste dito, at makakakuha ka ng table na maayos ang pagkakahanay sa plain text at lumalabas nang tama sa GitHub.</p>

<h2>Ano ang magagawa mo dito?</h2>
<ul>
    <li>I-paste ang mga cell mula sa spreadsheet o CSV.</li>
    <li>Lagyan ng padding ang mga column para madaling basahin ang table bilang plain text.</li>
    <li>Ihanay ang mga column sa kaliwa, gitna o kanan.</li>
    <li>I-escape ang mga <code>|</code> character sa loob ng mga cell.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Kopyahin ang mga cell mula sa iyong spreadsheet at i-paste ang mga ito sa Input pane.</li>
    <li>Piliin ang pagkakahanay at kung ang unang row ay header.</li>
    <li>Kopyahin ang Markdown at ilagay ito sa iyong README, issue o notes.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
