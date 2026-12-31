{{-- vat-calculator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Add VAT or take it out</h2>
<p>Make an invoice from a net price, or find how much tax is in a receipt. The same sums work for GST and other sales taxes that are a percentage of the price.</p>

<h2>The formulas</h2>
<table>
    <thead>
        <tr><th>You know</th><th>You want</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Price without VAT</td><td>Price with VAT</td><td>Net × (1 + rate ÷ 100)</td></tr>
        <tr><td>Price with VAT</td><td>Price without VAT</td><td>Total ÷ (1 + rate ÷ 100)</td></tr>
        <tr><td>Price with VAT</td><td>VAT</td><td>Total − net price</td></tr>
    </tbody>
</table>

<h2>About rounding</h2>
<p>The VAT is rounded to two decimals. On an invoice with many lines, rounding each line can give a total that differs by a cent or two from rounding once at the end. Follow the rule used in your country.</p>
