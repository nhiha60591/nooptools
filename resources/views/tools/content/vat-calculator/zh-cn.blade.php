{{-- vat-calculator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>加上或扣除增值税</h2>
<p>可以根据不含税价开具发票,也可以算出收据中包含多少税额。同样的算法也适用于 GST 以及其他按价格百分比计算的销售税。</p>

<h2>计算公式</h2>
<table>
    <thead>
        <tr><th>已知</th><th>求</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>不含税价</td><td>含税价</td><td>不含税价 × (1 + 税率 ÷ 100)</td></tr>
        <tr><td>含税价</td><td>不含税价</td><td>含税价 ÷ (1 + 税率 ÷ 100)</td></tr>
        <tr><td>含税价</td><td>增值税</td><td>含税价 − 不含税价</td></tr>
    </tbody>
</table>

<h2>关于四舍五入</h2>
<p>增值税会四舍五入到两位小数。如果发票有很多行,逐行四舍五入得到的合计,可能与最后一次性四舍五入的结果相差一两分钱。请遵循所在国家或地区的规定。</p>
