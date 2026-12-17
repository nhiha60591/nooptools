{{-- html-to-markdown page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang HTML sa Markdown</h2>
<p>Ginagawang nababasang Markdown ng converter na ito ang HTML. I-paste ang isang web page, email template o CMS export at makakakuha ka ng Markdown na maaari mong ilagay sa README, sa static site generator tulad ng Hugo o Jekyll, sa wiki, o sa documentation site.</p>

<h2>Ano ang magagawa mo gamit ang converter na ito?</h2>
<ul>
    <li>I-convert ang mga heading, talata, bold, italic, link, larawan, quote at code block.</li>
    <li>Panatilihin ang mga nested na bulleted at numbered list, na may tamang indentation.</li>
    <li>Pumili ng CommonMark o GitHub Flavored Markdown (GFM). Dinadagdagan ng GFM ang table, strikethrough at task list.</li>
    <li>Magbukas ng .html na file mula sa iyong computer, pagkatapos ay kopyahin ang resulta o i-download ito bilang .md na file.</li>
    <li>Gamitin ito sa Windows, macOS, Linux, Android at iOS sa anumang modernong browser.</li>
</ul>

<h2>Paano i-convert ang HTML sa Markdown</h2>
<ol>
    <li>I-paste ang iyong HTML sa Input pane, o i-click ang Open file para i-load ang isang .html na file.</li>
    <li>Pumili ng Markdown flavor: GitHub Flavored para sa table at task list, o CommonMark para sa mahigpit na standard.</li>
    <li>Lalabas ang Markdown sa Output pane habang nagta-type ka.</li>
    <li>I-click ang Copy para kopyahin ito, o ang Download para i-save ito bilang .md na file.</li>
</ol>

<h2>Paano ito gumagana?</h2>
<p>Ang iyong HTML ay pinoproseso ng sarili mong HTML parser ng browser, ang parehong nagpapakita ng mga web page, kaya kahit magulo o kulang na markup ay binabasa ito ayon sa paraan ng pagbasa ng browser. Hindi pinapansin ang script, style at form, at walang anumang pinapatakbo o dinadownload.</p>
<p>Ganap na nangyayari ang conversion sa iyong device. Hindi kailanman ina-upload ang iyong HTML sa aming mga server.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
