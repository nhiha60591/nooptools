{{-- binary-to-text page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert binary and ASCII codes to text</h2>
<p>Computers store text as numbers. This tool turns those numbers back into readable text, or turns text into binary, hex, octal or decimal codes for puzzles, lessons and debugging.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Decode binary like <code>01001000 01101001</code> to text.</li>
    <li>Turn ASCII codes such as <code>72 101 108 108 111</code> into words.</li>
    <li>Encode text as binary, hex, octal or decimal.</li>
    <li>Paste bytes with spaces, commas or no separator at all.</li>
    <li>Use any language and emoji: bytes are read as UTF-8.</li>
</ul>

<h2>How to convert binary to text</h2>
<ol>
    <li>Paste the codes into the Input pane.</li>
    <li>Choose the format: Binary, Hex, Decimal or Octal.</li>
    <li>Use Swap to turn text back into codes.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
