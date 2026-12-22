{{-- compound-interest-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Watch your money grow</h2>
<p>Enter a starting amount, how much you add each month, the interest rate and how many years you will save. You see the final balance, how much of it is interest and the effective annual rate for the compounding you choose.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter the <strong>Starting amount</strong> and the <strong>Monthly contribution</strong>.</li>
    <li>Enter the <strong>Annual interest rate</strong> and the number of <strong>Years</strong>.</li>
    <li>Under <strong>Settings</strong>, choose how often interest is compounded.</li>
    <li>Read the result. It updates as you type.</li>
</ol>

<h2>The formula</h2>
<table>
    <thead>
        <tr><th>Result</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Monthly growth (g)</td><td>(1 + rate ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Final balance</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Effective annual rate</td><td>(1 + rate ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Interest earned</td><td>final balance − P − C × n</td></tr>
    </tbody>
</table>
<p>P is the starting amount, C the monthly contribution, n the number of months and k the number of times interest is compounded a year (1, 4, 12 or 365).</p>

<h2>Worked example</h2>
<p>Starting with 10,000.00 and adding 200.00 a month at 7% compounded monthly, you have 54,713.58 after 10 years. You put in 34,000.00, so 20,713.58 is interest.</p>
<x-calculator-example :tool="$tool" />

<h2>Time does the heavy lifting</h2>
<p>Interest earns interest, so growth speeds up the longer you wait. With the numbers above, 20 years instead of 10 more than doubles the result, although you only add 24,000.00 more. Starting early matters more than the compounding frequency.</p>
