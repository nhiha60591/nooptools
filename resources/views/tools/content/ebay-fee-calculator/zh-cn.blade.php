{{-- ebay-fee-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>计算您的 eBay 手续费和利润</h2>
<p>eBay 会对整个订单收取成交费,另外还有一笔小额的每单费用;如果您推广了商品,还要支付广告费。输入一笔销售,即可查看每一项费用以及您最终的收入。</p>

<h2>使用方法</h2>
<ol>
    <li>输入<strong>商品价格</strong>和向买家<strong>收取的运费</strong>。</li>
    <li>输入<strong>您的成本</strong>,包括商品、包装和邮寄费用。</li>
    <li>在<strong>设置</strong>中,检查所属类别的<strong>成交费 (%)</strong>,并设置您的<strong>推广广告费率 (%)</strong>;不投放广告则填 0。</li>
    <li>查看结果。结果会随着您的输入实时更新。</li>
</ol>

<h2>eBay 费用一览(美国站)</h2>
<table>
    <thead>
        <tr><th>费用</th><th>费率</th><th>收费基数</th></tr>
    </thead>
    <tbody>
        <tr><td>成交费(大多数类别)</td><td>13.6%</td><td>商品价格 + 运费,最高 7,500</td></tr>
        <tr><td>7,500 以上部分的成交费</td><td>2.35%</td><td>超过 7,500 的部分</td></tr>
        <tr><td>每单费用</td><td>0.30;订单超过 10 时为 0.40</td><td>每个订单</td></tr>
        <tr><td>Promoted Listings</td><td>您设置的广告费率</td><td>来自推广商品的订单</td></tr>
    </tbody>
</table>
<p>eBay 还会对销售税收取成交费,此处未包含这部分。店铺卖家和高评级卖家可能享有更低的费率。</p>

<h2>计算示例</h2>
<p>一件商品售价 50.00,另收运费 10.00,成本为 20.00。成交费为 8.16,每单费用为 0.40,最终利润为 31.44。</p>
<x-calculator-example :tool="$tool" />

<h2>让每笔销售留住更多利润的小技巧</h2>
<ul>
    <li>eBay 会对运费也收取手续费,因此请按实际邮寄成本收取运费。</li>
    <li>查一下您所属类别的费率。有些类别高于或低于 13.6%。</li>
    <li>尝试不同的广告费率,看看您能承受多大的推广力度。</li>
</ul>
