{{-- paypal-fee-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>双向计算 PayPal 手续费</h2>
<p>查看 PayPal 从一笔付款中收取多少费用,或需要请求多少金额才能在扣费后收到完整金额。</p>

<h2>使用方法</h2>
<ol>
    <li>在<strong>设置</strong>下选择一种<strong>模式</strong>:“按金额计算手续费”或“需请求的金额”。</li>
    <li>输入<strong>付款金额</strong>,或<strong>希望收到的金额</strong>。</li>
    <li>选择<strong>付款类型</strong>,如果付款来自其他国家或地区,请开启<strong>国际付款</strong>。</li>
    <li>查看手续费,以及您收到的金额或需请求的金额。</li>
</ol>

<h2>PayPal 手续费一览(美国)</h2>
<table>
    <thead>
        <tr><th>付款类型</th><th>手续费</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal 结账</td><td>3.49% + 0.49</td></tr>
        <tr><td>银行卡付款</td><td>2.99% + 0.49</td></tr>
        <tr><td>商品和服务</td><td>2.99%</td></tr>
        <tr><td>国际付款</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>不含货币转换费。</p>

<h2>计算示例</h2>
<p>客户通过 PayPal 结账支付 100.00。PayPal 收取 3.98,因此您的账户会收到 96.02。若想完整收到 100.00,请改为请求 104.12。</p>
<x-calculator-example :tool="$tool" />
