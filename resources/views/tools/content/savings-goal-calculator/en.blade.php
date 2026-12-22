{{-- savings-goal-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Turn a goal into a monthly plan</h2>
<p>Whether it is a house deposit, a car or an emergency fund, enter how much you need, what you have saved already, the interest rate and when you need the money. You see how much to put aside each month to get there.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter your <strong>Savings goal</strong> and your <strong>Current savings</strong>.</li>
    <li>Enter the <strong>Annual interest rate</strong> your savings earn. Use 0% for cash.</li>
    <li>Enter the <strong>Years to reach the goal</strong>.</li>
    <li>Read the monthly deposit. It updates as you type.</li>
</ol>

<h2>The formula</h2>
<table>
    <thead>
        <tr><th>Result</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Monthly growth (g)</td><td>1 + rate ÷ 12</td></tr>
        <tr><td>Still needed</td><td>goal − current savings × g<sup>n</sup></td></tr>
        <tr><td>Monthly deposit</td><td>still needed × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n is the number of months. With no interest, the monthly deposit is simply what is still needed ÷ n.</p>

<h2>Worked example</h2>
<p>To reach 50,000.00 in 5 years with 5,000.00 saved at 4%, you need to deposit 662.08 a month. You put in 39,724.61, and interest adds 5,275.39.</p>
<x-calculator-example :tool="$tool" />

<h2>Make it stick</h2>
<ul>
    <li><strong>Automate it.</strong> Set up a standing transfer on payday so the money is saved before you can spend it.</li>
    <li><strong>Give it more time.</strong> One extra year lowers the monthly deposit and lets interest do more of the work.</li>
    <li><strong>Check again.</strong> When your rate or savings change, enter the new numbers to keep the plan on track.</li>
</ul>
