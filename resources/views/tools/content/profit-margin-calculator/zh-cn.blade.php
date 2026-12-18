{{-- profit-margin-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>利润、毛利率、加价率与售价,一次算清</h2>
<p>输入商品的成本和售价,即可查看利润、毛利率和加价率。也可以从目标毛利率或目标加价率出发,算出合适的售价。</p>

<h2>使用方法</h2>
<ol>
    <li>在<strong>设置</strong>中选择<strong>模式</strong>。</li>
    <li>输入商品的<strong>成本</strong>。</li>
    <li>根据所选模式,输入<strong>售价</strong>、<strong>目标毛利率</strong>或<strong>目标加价率</strong>。</li>
    <li>查看结果。结果会随着输入实时更新。</li>
</ol>

<h2>计算公式</h2>
<table>
    <thead>
        <tr><th>结果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>利润</td><td>售价 − 成本</td></tr>
        <tr><td>毛利率</td><td>(售价 − 成本) ÷ 售价</td></tr>
        <tr><td>加价率</td><td>(售价 − 成本) ÷ 成本</td></tr>
        <tr><td>根据毛利率计算售价</td><td>成本 ÷ (1 − 毛利率)</td></tr>
        <tr><td>根据加价率计算售价</td><td>成本 × (1 + 加价率)</td></tr>
    </tbody>
</table>

<h2>计算示例</h2>
<p>某商品成本为 40.00,售价为 100.00。利润为 60.00,毛利率为 60%,加价率为 150%。</p>
<x-calculator-example :tool="$tool" />

<h2>毛利率还是加价率?</h2>
<p>在售价相同的情况下,毛利率总是低于加价率。50% 的加价率只相当于 33.33% 的毛利率,因此请务必弄清楚定价目标指的是哪一个。</p>
