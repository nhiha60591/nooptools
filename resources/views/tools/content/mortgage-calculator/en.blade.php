{{-- mortgage-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Your full monthly housing payment</h2>
<p>A mortgage payment is more than the loan itself. Enter the home price, your down payment, the interest rate and the term, then add property tax, home insurance and HOA dues to see what you will actually pay each month.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter the <strong>Home price</strong> and your <strong>Down payment</strong> as a percentage of it.</li>
    <li>Enter the <strong>Annual interest rate</strong> and the <strong>Loan term</strong> in years.</li>
    <li>Enter the yearly <strong>Property tax</strong> and <strong>Home insurance</strong>, and any monthly <strong>HOA dues</strong>. Leave them at 0 to see principal and interest only.</li>
    <li>Read the result. It updates as you type.</li>
</ol>

<h2>The formula</h2>
<table>
    <thead>
        <tr><th>Result</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Loan amount (P)</td><td>home price − down payment</td></tr>
        <tr><td>Principal &amp; interest</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Monthly payment</td><td>principal &amp; interest + (property tax + insurance) ÷ 12 + HOA</td></tr>
        <tr><td>Total interest</td><td>principal &amp; interest × n − P</td></tr>
    </tbody>
</table>
<p>r is the monthly rate (annual rate ÷ 12) and n the number of monthly payments (years × 12).</p>

<h2>Worked example</h2>
<p>A 400,000.00 home with 20% down leaves a 320,000.00 loan. At 6.5% over 30 years, principal and interest are 2,022.62 a month. With 4,800.00 property tax and 1,500.00 insurance a year, the full payment is 2,547.62.</p>
<x-calculator-example :tool="$tool" />

<h2>Before you apply</h2>
<ul>
    <li><strong>PMI.</strong> With less than 20% down, lenders often add private mortgage insurance. Add its yearly cost to the insurance field.</li>
    <li><strong>Closing costs.</strong> Fees at signing are usually 2–5% of the loan and are not part of the monthly payment.</li>
    <li><strong>Term.</strong> A 15-year loan has a higher payment than a 30-year one, but far less total interest.</li>
</ul>
