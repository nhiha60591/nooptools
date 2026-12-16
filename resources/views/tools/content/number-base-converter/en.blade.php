{{-- number-base-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert between hex, decimal, binary and octal</h2>
<p>Type a number in any base and see it in all four at once. It is handy for color codes, bit flags, memory addresses and file permissions.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Convert hex to decimal, decimal to hex, binary to decimal and more in one step.</li>
    <li>Use prefixes like <code>0x</code>, <code>0b</code> and <code>0o</code>, or pick the input base yourself.</li>
    <li>Convert many numbers at once, one per line.</li>
    <li>Work with very large and negative numbers without losing digits.</li>
    <li>Read binary easily: it is grouped in blocks of four bits.</li>
</ul>

<h2>How to convert a number</h2>
<ol>
    <li>Type or paste numbers into the Input pane, one per line.</li>
    <li>Leave From on Auto-detect, or choose the base you typed.</li>
    <li>Copy the result for the base you need.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
