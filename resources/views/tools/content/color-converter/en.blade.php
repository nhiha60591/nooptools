{{-- color-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert colors between HEX, RGB, HSL and OKLCH</h2>
<p>Paste a color in any common CSS format and get it in all the others, with a swatch to check it. Useful when a design file, a brand guide and your CSS all use different formats.</p>

<h2>What can you do with this color converter?</h2>
<ul>
    <li>Enter HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL or OKLCH.</li>
    <li>Keep transparency: colors with alpha, such as <code>#3b82f680</code>, keep it in every format.</li>
    <li>Copy the result as modern CSS color syntax.</li>
</ul>

<h2>How to convert a color</h2>
<ol>
    <li>Paste a color into the Input pane.</li>
    <li>Check the swatch, then copy the format you need from the Output pane.</li>
</ol>

<h2>Which color format should I use?</h2>
<table>
    <thead><tr><th>Format</th><th>Good for</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>The shortest form, supported everywhere</td></tr>
        <tr><td>RGB</td><td>Working with red, green and blue channels directly</td></tr>
        <tr><td>HSL</td><td>Making a color lighter, darker or less saturated by hand</td></tr>
        <tr><td>OKLCH</td><td>Color palettes where equal lightness steps look equal to the eye</td></tr>
    </tbody>
</table>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
