{{-- profit-margin-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup and price in one place</h2>
<p>Enter what an item costs you and what you sell it for to see your profit, margin and markup. Or start from a target margin or markup to find the right price.</p>

<h2>How to use it</h2>
<ol>
    <li>Under <strong>Settings</strong>, choose a <strong>Mode</strong>.</li>
    <li>Enter the <strong>Cost</strong> of the item.</li>
    <li>Enter the <strong>Selling price</strong>, the <strong>Target margin</strong> or the <strong>Target markup</strong>, depending on the mode.</li>
    <li>Read the result. It updates as you type.</li>
</ol>

<h2>The formulas</h2>
<table>
    <thead>
        <tr><th>Result</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Profit</td><td>price − cost</td></tr>
        <tr><td>Margin</td><td>(price − cost) ÷ price</td></tr>
        <tr><td>Markup</td><td>(price − cost) ÷ cost</td></tr>
        <tr><td>Price from margin</td><td>cost ÷ (1 − margin)</td></tr>
        <tr><td>Price from markup</td><td>cost × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Worked example</h2>
<p>An item costs 40.00 and sells for 100.00. The profit is 60.00, a 60% margin and a 150% markup.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin or markup?</h2>
<p>Margin is always lower than markup for the same price. A 50% markup is only a 33.33% margin, so make sure you know which one a price target means.</p>
