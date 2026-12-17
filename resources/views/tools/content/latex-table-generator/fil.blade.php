{{-- latex-table-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gumawa ng LaTeX table mula sa spreadsheet</h2>
<p>Ang pag-type ng LaTeX tabular nang mano-mano ay nangangailangan ng pagbibilang ng ampersand at pag-escape ng mga simbolo. I-paste ang iyong resulta mula sa Excel, Google Sheets o CSV file at makakakuha ka ng table na handa na para sa iyong papel o thesis.</p>

<h2>Ano ang magagawa mo rito?</h2>
<ul>
    <li>Gumawa ng kumpletong <code>table</code> at <code>tabular</code> environment.</li>
    <li>I-escape ang <code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> at iba pang espesyal na character.</li>
    <li>I-bold ang header row at magdagdag ng border, o panatilihing simple.</li>
    <li>I-align ang mga column sa kaliwa, gitna o kanan.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Kopyahin ang mga cell mula sa iyong spreadsheet at i-paste ang mga ito sa Input pane.</li>
    <li>Piliin ang alignment, header at border.</li>
    <li>Kopyahin ang LaTeX sa iyong dokumento at i-edit ang caption.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
