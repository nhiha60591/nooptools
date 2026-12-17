{{-- speed-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert speed units</h2>
<p>Convert a speed limit from km/h to mph, a wind speed from knots to m/s, or a running pace for training.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Includes m/s, km/h, mph, knots, ft/s and Mach.</li>
    <li>Convert many values at once, one per line.</li>
    <li>Add a unit after a number, like <code>20 kn</code>, to convert that line from it.</li>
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
