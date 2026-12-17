{{-- time-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert time units</h2>
<p>How many minutes are in 1.5 hours? How many seconds in a year? Convert durations from nanoseconds to centuries.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Uses an average Gregorian year (365.2425 days) for months and years.</li>
    <li>Convert many values at once, one per line.</li>
    <li>Add a unit after a number, like <code>3 d</code>, to convert that line from it.</li>
    <li>Choose <em>All units</em> to see a value in every unit.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Choose the units to convert from and to.</li>
    <li>Enter values, one per line.</li>
    <li>Copy the result, or use Swap to convert back.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
