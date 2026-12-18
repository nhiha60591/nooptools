{{-- shopify-fee-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>定价之前，先算清 Shopify 手续费</h2>
<p>每笔 Shopify 订单都要支付一笔支付手续费，具体金额取决于您的套餐和支付服务商。输入一笔订单的信息，即可查看手续费、利润、利润率和保本价格。</p>

<h2>使用方法</h2>
<ol>
    <li>输入<strong>商品价格</strong>和向顾客<strong>收取的运费</strong>。</li>
    <li>输入<strong>你的成本</strong>，包括商品、包装和邮寄费用。</li>
    <li>在<strong>设置</strong>中选择您的<strong>套餐</strong>，并在<strong>支付方式</strong>中选择顾客的付款方式。</li>
    <li>查看结果。结果会随着您的输入实时更新。</li>
</ol>

<h2>Shopify 手续费一览（美国，线上订单）</h2>
<table>
    <thead>
        <tr><th>套餐</th><th>Shopify Payments</th><th>第三方手续费</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2.9% + 0.30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2.7% + 0.30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2.5% + 0.30</td><td>0.6%</td></tr>
    </tbody>
</table>
<p>使用 PayPal 时，除第三方手续费外，还要加上 PayPal 自身收取的 3.49% + 0.49。套餐月费、应用费用和线下收款费率均不包含在内。</p>

<h2>计算示例</h2>
<p>一家使用 Basic 套餐和 Shopify Payments 的店铺，以 40.00 的价格售出一件商品，并包邮。该商品成本为 15.00。银行卡手续费为 1.46，利润为 23.54。</p>
<x-calculator-example :tool="$tool" />

<h2>让每笔销售多留一点利润的小技巧</h2>
<ul>
    <li>使用 Shopify Payments 可以完全免去第三方手续费。</li>
    <li>更高的套餐费率更低，但只有当您的销售额足以抵消其更高的月费时才划算。</li>
    <li>用套餐月费除以订单数，即可得出每笔订单分摊的套餐成本。</li>
</ul>
