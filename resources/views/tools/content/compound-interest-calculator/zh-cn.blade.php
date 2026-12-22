{{-- compound-interest-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>看着你的钱不断增长</h2>
<p>输入初始金额、每月追加的金额、利率以及储蓄的年数,即可看到最终余额、其中有多少是利息,以及所选计息方式对应的实际年利率。</p>

<h2>使用方法</h2>
<ol>
    <li>输入<strong>初始金额</strong>和<strong>每月存入</strong>。</li>
    <li>输入<strong>年利率</strong>和<strong>年数</strong>。</li>
    <li>在<strong>设置</strong>中,选择计息频率。</li>
    <li>查看结果。结果会随着输入实时更新。</li>
</ol>

<h2>计算公式</h2>
<table>
    <thead>
        <tr><th>结果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>每月增长系数 (g)</td><td>(1 + 利率 ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>最终余额</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>实际年利率</td><td>(1 + 利率 ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>所得利息</td><td>最终余额 − P − C × n</td></tr>
    </tbody>
</table>
<p>P 为初始金额,C 为每月存入金额,n 为月数,k 为每年计息次数(1、4、12 或 365)。</p>

<h2>计算示例</h2>
<p>初始金额为 10,000.00,每月追加 200.00,年利率 7%,按月计息,10 年后你将拥有 54,713.58。你共存入 34,000.00,因此其中 20,713.58 是利息。</p>
<x-calculator-example :tool="$tool" />

<h2>时间是最大的功臣</h2>
<p>利息会再生利息,所以时间越长,增长越快。以上面的数字为例,把 10 年延长到 20 年,最终结果会翻一倍还多,而你只多存入了 24,000.00。尽早开始比计息频率更重要。</p>
