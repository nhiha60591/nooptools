{{-- shopify-fee-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Know your Shopify fees before you set a price</h2>
<p>Every Shopify order pays a payment fee that depends on your plan and payment provider. Enter one order to see the fees, your profit, your margin and your break-even price.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter the <strong>Item price</strong> and the <strong>Shipping charged</strong> to the customer.</li>
    <li>Enter <strong>Your costs</strong> for the product, packaging and postage.</li>
    <li>Under <strong>Settings</strong>, choose your <strong>Plan</strong> and how customers pay in <strong>Payments</strong>.</li>
    <li>Read the result. It updates as you type.</li>
</ol>

<h2>Shopify fees at a glance (US, online orders)</h2>
<table>
    <thead>
        <tr><th>Plan</th><th>Shopify Payments</th><th>Third-party fee</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2.9% + 0.30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2.7% + 0.30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2.5% + 0.30</td><td>0.6%</td></tr>
    </tbody>
</table>
<p>With PayPal, its own fee of 3.49% + 0.49 is added to the third-party fee. Your monthly plan price, apps and in-person rates are not included.</p>

<h2>Worked example</h2>
<p>A store on the Basic plan with Shopify Payments sells an item for 40.00 with free shipping. The item costs 15.00. The card fee is 1.46, which leaves 23.54 profit.</p>
<x-calculator-example :tool="$tool" />

<h2>Tips to keep more of each sale</h2>
<ul>
    <li>Shopify Payments avoids the third-party fee completely.</li>
    <li>A higher plan has lower rates, but only pays off once your sales cover its higher monthly price.</li>
    <li>Divide your monthly plan price by your orders to see its cost per order.</li>
</ul>
