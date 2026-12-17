{{-- binary-to-text page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang binary at ASCII code pabalik sa text</h2>
<p>Ang mga computer ay nag-iimbak ng text bilang mga numero. Ginagawang nababasang text ng tool na ito ang mga numerong iyon, o ginagawang binary, hex, octal o decimal na code ang text para sa mga puzzle, aralin, at debugging.</p>

<h2>Ano ang magagawa mo sa converter na ito?</h2>
<ul>
    <li>I-decode ang binary tulad ng <code>01001000 01101001</code> pabalik sa text.</li>
    <li>Gawing mga salita ang mga ASCII code tulad ng <code>72 101 108 108 111</code>.</li>
    <li>I-encode ang text bilang binary, hex, octal o decimal.</li>
    <li>I-paste ang mga byte na may espasyo, kuwit, o walang separator.</li>
    <li>Gamitin ang anumang wika at emoji: binabasa ang mga byte bilang UTF-8.</li>
</ul>

<h2>Paano i-convert ang binary sa text</h2>
<ol>
    <li>I-paste ang mga code sa Input pane.</li>
    <li>Piliin ang format: Binary, Hex, Decimal o Octal.</li>
    <li>Gamitin ang Swap para gawing code muli ang text.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
