{{-- css-validator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Check your CSS for errors</h2>
<p>A typo in a property name or a wrong value makes the browser silently skip that line. This validator lists every problem with its line number, so you can fix it before it reaches production.</p>

<h2>What does the CSS validator check?</h2>
<ul>
    <li>Unknown properties, such as <code>colr</code> instead of <code>color</code>.</li>
    <li>Invalid values, such as <code>width: 10 px</code> or too many values for <code>margin</code>.</li>
    <li>Invalid selectors and rules without a selector.</li>
    <li>Missing or extra braces, and unknown at-rules.</li>
    <li>Modern CSS: custom properties, nesting, <code>@layer</code>, <code>@container</code> and more.</li>
</ul>

<h2>How to validate CSS</h2>
<ol>
    <li>Paste your stylesheet into the Input pane, or open a <code>.css</code> file.</li>
    <li>Read the report: each problem shows its line number.</li>
    <li>Fix the lines in your editor and paste again to confirm.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
