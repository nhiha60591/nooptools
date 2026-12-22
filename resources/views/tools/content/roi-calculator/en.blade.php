{{-- roi-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Was it worth it?</h2>
<p>Return on investment (ROI) shows how much an investment earned compared with what it cost. Enter what you put in and what you got back to see the gain, the ROI and the money multiple. Add how long you held it to see the annualized ROI, so you can compare investments of different lengths.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter the <strong>Amount invested</strong>, including fees.</li>
    <li>Enter the <strong>Amount returned</strong>: the sale price or current value, plus any income it paid.</li>
    <li>Optionally enter the <strong>Years held</strong>.</li>
    <li>Read the result. It updates as you type.</li>
</ol>

<h2>The formulas</h2>
<table>
    <thead>
        <tr><th>Result</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Gain</td><td>returned − invested</td></tr>
        <tr><td>ROI</td><td>(returned − invested) ÷ invested</td></tr>
        <tr><td>Annualized ROI</td><td>(returned ÷ invested)<sup>1 ÷ years</sup> − 1</td></tr>
        <tr><td>Money multiple</td><td>returned ÷ invested</td></tr>
    </tbody>
</table>

<h2>Worked example</h2>
<p>You invest 10,000.00 and get back 15,000.00 after 3 years. The gain is 5,000.00, a 50% ROI, which is 14.47% a year annualized.</p>
<x-calculator-example :tool="$tool" />

<h2>Why annualized ROI matters</h2>
<p>A 50% return sounds better than 30%, but not if it took ten years instead of two. Annualized ROI puts both on the same yearly scale: 50% over 10 years is about 4.1% a year, while 30% over 2 years is about 14% a year.</p>
