{{-- etsy-fee-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>See what you keep from every Etsy sale</h2>
<p>Etsy takes several small fees from each order, and they add up quickly. Enter one product and the calculator shows every fee, your profit, your margin and the lowest price that still covers your costs.</p>

<h2>How to use it</h2>
<ol>
    <li>Enter the <strong>Item price</strong> your buyer pays for the product.</li>
    <li>Enter the <strong>Shipping charged</strong> to the buyer, or 0 for free shipping.</li>
    <li>Enter <strong>Your costs</strong>: materials, packaging and the postage you pay.</li>
    <li>Under <strong>Settings</strong>, choose your <strong>Shop country</strong> and whether the sale came from <strong>Offsite Ads</strong>.</li>
    <li>Read your profit, margin, fees and break-even price. They update as you type.</li>
</ol>

<h2>Etsy fees at a glance</h2>
<table>
    <thead>
        <tr><th>Fee</th><th>Rate</th><th>Charged on</th></tr>
    </thead>
    <tbody>
        <tr><td>Listing fee</td><td>0.20 USD</td><td>Each item sold</td></tr>
        <tr><td>Transaction fee</td><td>6.5%</td><td>Item price + shipping</td></tr>
        <tr><td>Payment processing (US, Canada, Australia)</td><td>3% + 0.25</td><td>Order total</td></tr>
        <tr><td>Payment processing (UK)</td><td>4% + 0.20</td><td>Order total</td></tr>
        <tr><td>Payment processing (EU)</td><td>4% + 0.30</td><td>Order total</td></tr>
        <tr><td>Offsite Ads</td><td>15%, or 12% for shops over 10,000 USD a year</td><td>Orders from an ad, up to 100 per order</td></tr>
    </tbody>
</table>
<p>Regulatory operating fees, currency conversion and sales tax are not included.</p>

<h2>Worked example</h2>
<p>A US shop sells an item for 25.00 and charges 5.00 for shipping. Materials, packaging and postage cost 12.00. Etsy's fees come to 3.30, about 11% of the order, which leaves 14.70 profit.</p>
<x-calculator-example :tool="$tool" />

<h2>Tips to keep more of each sale</h2>
<ul>
    <li>Etsy charges its fees on shipping too, so include real postage in <strong>Your costs</strong>.</li>
    <li>Check your margin with Offsite Ads turned on before you set a price.</li>
    <li>Never price below the break-even price, or every sale loses money.</li>
</ul>
