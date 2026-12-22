{{-- loan-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>What a loan really costs</h2>
<p>Enter how much you borrow, the annual interest rate and how long you have to pay it back. You see the monthly payment, the total interest, the total you pay and when the loan ends. Add an extra monthly payment to see how much sooner you are done and how much interest you save.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter the <strong>Loan amount</strong>.</li>
    <li>Enter the <strong>Annual interest rate</strong> from your loan offer.</li>
    <li>Under <strong>Settings</strong>, choose whether the term is in years or months, then enter the <strong>Loan term</strong>.</li>
    <li>Optionally enter an <strong>Extra monthly payment</strong>.</li>
    <li>Read the result. It updates as you type.</li>
</ol>

<h2>The formula</h2>
<table>
    <thead>
        <tr><th>Result</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Monthly rate (r)</td><td>annual rate ÷ 12</td></tr>
        <tr><td>Monthly payment</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Total paid</td><td>monthly payment × n</td></tr>
        <tr><td>Total interest</td><td>total paid − P</td></tr>
    </tbody>
</table>
<p>P is the loan amount and n the number of monthly payments. With extra payments, the loan is paid off month by month: each month's interest is charged on the balance that is left, and the rest of the payment reduces the balance.</p>

<h2>Worked example</h2>
<p>A loan of 20,000.00 at 6.5% a year over 5 years has a monthly payment of 391.32. Over 60 payments you pay 23,479.38, of which 3,479.38 is interest.</p>
<x-calculator-example :tool="$tool" />

<h2>Ways to pay less interest</h2>
<ul>
    <li><strong>Pay extra each month.</strong> In the example above, 100.00 extra a month ends the loan 13 months early and saves 823.87 in interest.</li>
    <li><strong>Choose a shorter term.</strong> The monthly payment is higher, but interest has less time to build up.</li>
    <li><strong>Compare rates.</strong> Even half a percentage point makes a real difference on a large or long loan.</li>
</ul>
<p>Check with your lender that extra payments go to the principal and that there is no early repayment fee.</p>
