{{-- temperature-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert temperatures</h2>
<p>Check the weather in another country, set an oven from a foreign recipe, or work in Kelvin for science class.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Supports Celsius, Fahrenheit, Kelvin and Rankine, including negative values.</li>
    <li>Convert many values at once, one per line.</li>
    <li>Add a unit after a number, like <code>300 K</code>, to convert that line from it.</li>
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
