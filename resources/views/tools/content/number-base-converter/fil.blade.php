{{-- number-base-converter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang hex, decimal, binary at octal</h2>
<p>I-type ang numero sa anumang base at makikita mo agad ito sa lahat ng apat. Kapaki-pakinabang ito para sa mga color code, bit flag, memory address at file permission.</p>

<h2>Ano ang magagawa mo sa converter na ito?</h2>
<ul>
    <li>I-convert ang hex sa decimal, decimal sa hex, binary sa decimal at iba pa sa isang hakbang lang.</li>
    <li>Gumamit ng mga prefix tulad ng <code>0x</code>, <code>0b</code> at <code>0o</code>, o piliin mo mismo ang input base.</li>
    <li>I-convert ang maraming numero nang sabay-sabay, isa kada linya.</li>
    <li>Magtrabaho sa napakalaki at negatibong mga numero nang hindi nawawala ang mga digit.</li>
    <li>Madaling basahin ang binary: pinagpapangkat ito sa mga bloke ng apat na bit.</li>
</ul>

<h2>Paano i-convert ang isang numero</h2>
<ol>
    <li>I-type o i-paste ang mga numero sa Input pane, isa kada linya.</li>
    <li>Iwanan ang From sa Auto-detect, o piliin ang base na ginamit mo sa pag-type.</li>
    <li>Kopyahin ang resulta para sa base na kailangan mo.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
