{{-- yaml-formatter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Maayos na YAML na mapagkakatiwalaan mo</h2>
<p>Nakasalalay ang YAML sa indentation, kaya ang isang maling espasyo ay maaaring makasira sa isang configuration file. Sinusuri ng tool na ito ang file at isinusulat itong muli nang may pantay na indentation, nang hindi binabago ang anumang value.</p>

<h2>Paano mag-format ng YAML</h2>
<ol>
    <li>I-paste ang iyong YAML o magbukas ng file.</li>
    <li>Pumili ng 2 o 4 na espasyo.</li>
    <li>I-on ang <strong>Ayusin ang mga susi</strong> kung gusto mong nakaayos nang alpabetikal ang mga key.</li>
    <li>Kopyahin o i-download ang resulta. Kung may error ang file, makikita mo ang linya at column nito.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

<h2>Mga karaniwang pagkakamali sa YAML</h2>
<ul>
    <li>Paggamit ng mga tab sa halip na mga espasyo</li>
    <li>Pag-iwan ng espasyo pagkatapos ng colon, gaya ng sa <code>name:Demo</code></li>
    <li>Pagsulat ng bersyon gaya ng <code>1.10</code> nang walang quote, na binabasa ng maraming programa bilang numerong 1.1</li>
</ul>
