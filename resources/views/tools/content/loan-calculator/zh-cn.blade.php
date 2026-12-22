{{-- loan-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>贷款到底要花多少钱</h2>
<p>输入贷款金额、年利率和还款期限,即可看到月供、总利息、总还款额以及贷款的还清时间。再加上每月额外还款,还能看到可以提前多久还清,以及能少付多少利息。</p>

<h2>使用方法</h2>
<ol>
    <li>输入<strong>贷款金额</strong>。</li>
    <li>输入贷款方案中的<strong>年利率</strong>。</li>
    <li>在<strong>设置</strong>中选择期限以年还是以月为单位,然后输入<strong>贷款期限</strong>。</li>
    <li>也可以输入<strong>每月额外还款</strong>。</li>
    <li>查看结果。结果会随着输入实时更新。</li>
</ol>

<h2>计算公式</h2>
<table>
    <thead>
        <tr><th>结果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>月利率 (r)</td><td>年利率 ÷ 12</td></tr>
        <tr><td>月供</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>总还款额</td><td>月供 × n</td></tr>
        <tr><td>总利息</td><td>总还款额 − P</td></tr>
    </tbody>
</table>
<p>P 为贷款金额,n 为月供期数。如果有额外还款,则按月逐期计算还款过程:每月利息按剩余本金计收,月供中扣除利息后的部分用于减少本金。</p>

<h2>计算示例</h2>
<p>贷款 20,000.00,年利率 6.5%,期限 5 年,月供为 391.32。60 期共还款 23,479.38,其中利息为 3,479.38。</p>
<x-calculator-example :tool="$tool" />

<h2>少付利息的方法</h2>
<ul>
    <li><strong>每月额外还款。</strong>在上面的示例中,每月多还 100.00,可提前 13 个月还清,并少付利息 823.87。</li>
    <li><strong>选择更短的期限。</strong>月供会更高,但利息累积的时间更短。</li>
    <li><strong>比较利率。</strong>对于金额较大或期限较长的贷款,哪怕只差半个百分点,影响也很明显。</li>
</ul>
<p>请向贷款机构确认,额外还款是否会用于偿还本金,以及是否收取提前还款手续费。</p>
