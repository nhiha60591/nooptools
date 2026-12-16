{{-- roman-numeral-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert Roman numerals</h2>
<p>Read the year on a building or a film's credits, or design a tattoo with an important date. The converter works both ways and handles whole dates.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Convert numbers from 1 to 3999 to Roman numerals.</li>
    <li>Convert Roman numerals back to numbers, and reject invalid forms like IIII.</li>
    <li>Convert dates part by part: <code>07.04.1776</code> becomes <code>VII.IV.MDCCLXXVI</code>.</li>
    <li>Convert many lines at once.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Enter a number, a Roman numeral or a date on each line.</li>
    <li>Read the result next to it.</li>
    <li>Copy the result. For a tattoo, double-check the date order you want.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
