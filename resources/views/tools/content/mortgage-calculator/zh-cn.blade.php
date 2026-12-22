{{-- mortgage-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>你的每月完整住房支出</h2>
<p>房贷还款不只是贷款本身。输入房价、首付、利率和贷款期限,再加上房产税、房屋保险和 HOA 物业费,就能看到你每月实际需要支付的金额。</p>

<h2>使用方法</h2>
<ol>
    <li>输入<strong>房价</strong>,以及<strong>首付</strong>占房价的百分比。</li>
    <li>输入<strong>年利率</strong>和以年为单位的<strong>贷款期限</strong>。</li>
    <li>输入每年的<strong>房产税</strong>和<strong>房屋保险</strong>,以及每月的 <strong>HOA 物业费</strong>。保持为 0 则只显示本金和利息。</li>
    <li>查看结果。结果会随着输入实时更新。</li>
</ol>

<h2>计算公式</h2>
<table>
    <thead>
        <tr><th>结果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>贷款金额 (P)</td><td>房价 − 首付</td></tr>
        <tr><td>本金和利息</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>每月还款额</td><td>本金和利息 + (房产税 + 保险) ÷ 12 + HOA 物业费</td></tr>
        <tr><td>利息总额</td><td>本金和利息 × n − P</td></tr>
    </tbody>
</table>
<p>r 为月利率(年利率 ÷ 12),n 为月供期数(年数 × 12)。</p>

<h2>计算示例</h2>
<p>一套 400,000.00 的房子,首付 20%,贷款金额为 320,000.00。按 6.5% 的利率贷款 30 年,每月本金和利息为 2,022.62。如果每年房产税为 4,800.00、保险为 1,500.00,则每月完整还款额为 2,547.62。</p>
<x-calculator-example :tool="$tool" />

<h2>申请贷款之前</h2>
<ul>
    <li><strong>PMI。</strong>首付低于 20% 时,贷款机构通常会要求加收私人抵押贷款保险(PMI)。请把它的年费用加到保险一栏中。</li>
    <li><strong>过户成本(closing costs)。</strong>签约时的各项费用通常为贷款金额的 2–5%,不包含在每月还款额中。</li>
    <li><strong>贷款期限。</strong>15 年期贷款的每月还款额比 30 年期更高,但利息总额要少得多。</li>
</ul>
