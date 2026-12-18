{{-- paypal-fee-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calculate PayPal fees in both directions</h2>
<p>Find out how much PayPal keeps from a payment, or how much to ask for so you get the full amount after fees.</p>

<h2>How to use it</h2>
<ol>
    <li>Under <strong>Settings</strong>, choose a <strong>Mode</strong>: "Fee on amount" or "Amount to request".</li>
    <li>Enter the <strong>Payment amount</strong>, or the <strong>Amount you want to receive</strong>.</li>
    <li>Choose the <strong>Payment type</strong>, and turn on <strong>International</strong> for payments from another country.</li>
    <li>Read the fee and the amount you receive or should request.</li>
</ol>

<h2>PayPal fees at a glance (US)</h2>
<table>
    <thead>
        <tr><th>Payment type</th><th>Fee</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>Card payment</td><td>2.99% + 0.49</td></tr>
        <tr><td>Goods &amp; services</td><td>2.99%</td></tr>
        <tr><td>International payments</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>Currency conversion fees are not included.</p>

<h2>Worked example</h2>
<p>A customer pays 100.00 through PayPal Checkout. PayPal keeps 3.98, so 96.02 reaches your account. To receive the full 100.00, request 104.12 instead.</p>
<x-calculator-example :tool="$tool" />
