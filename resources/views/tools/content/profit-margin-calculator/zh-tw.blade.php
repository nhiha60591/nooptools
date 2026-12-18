{{-- profit-margin-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>毛利率、加成率與售價,一次搞定</h2>
<p>輸入商品的成本和售價,就能看到利潤、毛利率和加成率。也可以從目標毛利率或目標加成率出發,算出合適的售價。</p>

<h2>使用方式</h2>
<ol>
    <li>在<strong>設定</strong>中選擇<strong>模式</strong>。</li>
    <li>輸入商品的<strong>成本</strong>。</li>
    <li>依照所選模式,輸入<strong>售價</strong>、<strong>目標毛利率</strong>或<strong>目標加成率</strong>。</li>
    <li>查看結果。結果會隨著輸入即時更新。</li>
</ol>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>利潤</td><td>售價 − 成本</td></tr>
        <tr><td>毛利率</td><td>(售價 − 成本) ÷ 售價</td></tr>
        <tr><td>加成率</td><td>(售價 − 成本) ÷ 成本</td></tr>
        <tr><td>由毛利率計算售價</td><td>成本 ÷ (1 − 毛利率)</td></tr>
        <tr><td>由加成率計算售價</td><td>成本 × (1 + 加成率)</td></tr>
    </tbody>
</table>

<h2>計算範例</h2>
<p>某商品成本為 40.00,售價為 100.00。利潤為 60.00,毛利率為 60%,加成率為 150%。</p>
<x-calculator-example :tool="$tool" />

<h2>該看毛利率還是加成率?</h2>
<p>在相同售價下,毛利率一定低於加成率。50% 的加成率換算成毛利率只有 33.33%,所以請務必確認價格目標指的是哪一種。</p>
