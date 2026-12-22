{{-- savings-goal-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>把目标变成每月存款计划</h2>
<p>无论是首付款、买车还是应急备用金,只要输入您需要的金额、已有存款、利率以及用钱的时间,就能知道每月需要存多少钱才能达成目标。</p>

<h2>使用方法</h2>
<ol>
    <li>输入<strong>储蓄目标</strong>和<strong>当前存款</strong>。</li>
    <li>输入存款的<strong>年利率</strong>。如果是现金,请填 0%。</li>
    <li>输入<strong>达成目标的年数</strong>。</li>
    <li>查看每月存款金额。结果会随您的输入实时更新。</li>
</ol>

<h2>计算公式</h2>
<table>
    <thead>
        <tr><th>结果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>月增长系数 (g)</td><td>1 + 利率 ÷ 12</td></tr>
        <tr><td>还需存入的金额</td><td>目标 − 当前存款 × g<sup>n</sup></td></tr>
        <tr><td>每月存款</td><td>还需存入的金额 × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n 为月数。如果没有利息,每月存款就是还需存入的金额 ÷ n。</p>

<h2>计算示例</h2>
<p>要在 5 年内达到 50,000.00,已有存款 5,000.00,年利率 4%,则每月需存入 662.08。您共存入 39,724.61,利息为 5,275.39。</p>
<x-calculator-example :tool="$tool" />

<h2>坚持存下去的小技巧</h2>
<ul>
    <li><strong>自动转账。</strong>设置发薪日自动转账,在花掉之前先把钱存起来。</li>
    <li><strong>多给自己一些时间。</strong>多一年的时间可以降低每月存款额,让利息发挥更大作用。</li>
    <li><strong>定期重新计算。</strong>当利率或存款发生变化时,输入新的数字,让计划始终保持在正轨上。</li>
</ul>
