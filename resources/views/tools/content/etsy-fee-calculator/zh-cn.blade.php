{{-- etsy-fee-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>了解每笔 Etsy 销售你实际能赚多少</h2>
<p>Etsy 会从每笔订单中收取多项小额费用，累积起来相当可观。输入一件商品，计算器就会显示每项费用、你的利润、利润率，以及刚好能覆盖成本的最低价格。</p>

<h2>使用方法</h2>
<ol>
    <li>输入买家购买商品所支付的<strong>商品价格</strong>。</li>
    <li>输入向买家<strong>收取的运费</strong>，包邮则填 0。</li>
    <li>输入<strong>你的成本</strong>：材料、包装以及你支付的邮费。</li>
    <li>在<strong>设置</strong>中选择你的<strong>店铺所在国家/地区</strong>，以及这笔销售是否来自<strong>站外广告</strong>。</li>
    <li>查看你的利润、利润率、各项费用和保本价格。结果会随着你的输入实时更新。</li>
</ol>

<h2>Etsy 费用一览</h2>
<table>
    <thead>
        <tr><th>费用</th><th>费率</th><th>收费基数</th></tr>
    </thead>
    <tbody>
        <tr><td>刊登费</td><td>0.20 USD</td><td>每件售出的商品</td></tr>
        <tr><td>交易费</td><td>6.5%</td><td>商品价格 + 运费</td></tr>
        <tr><td>支付处理费（美国、加拿大、澳大利亚）</td><td>3% + 0.25</td><td>订单总额</td></tr>
        <tr><td>支付处理费（英国）</td><td>4% + 0.20</td><td>订单总额</td></tr>
        <tr><td>支付处理费（欧盟）</td><td>4% + 0.30</td><td>订单总额</td></tr>
        <tr><td>站外广告</td><td>15%；年销售额超过 10,000 USD 的店铺为 12%</td><td>来自广告的订单，每笔订单最高 100</td></tr>
    </tbody>
</table>
<p>不包含监管运营费、货币兑换费和销售税。</p>

<h2>计算示例</h2>
<p>一家美国店铺以 25.00 的价格出售一件商品，并收取 5.00 的运费。材料、包装和邮费共计 12.00。Etsy 的费用合计 3.30，约占订单的 11%，最终利润为 14.70。</p>
<x-calculator-example :tool="$tool" />

<h2>多赚一点的小技巧</h2>
<ul>
    <li>Etsy 对运费同样收取费用，因此请把实际邮费计入<strong>你的成本</strong>。</li>
    <li>定价前，先在开启站外广告的情况下检查你的利润率。</li>
    <li>切勿将价格定在保本价格以下，否则每卖一单都会亏钱。</li>
</ul>
