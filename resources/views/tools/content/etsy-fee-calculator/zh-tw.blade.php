{{-- etsy-fee-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>一眼看出每筆 Etsy 銷售你實際賺多少</h2>
<p>Etsy 會從每筆訂單中收取多項小額費用，累積起來相當可觀。輸入一項商品後，計算機就會列出每一項費用、你的利潤、利潤率，以及仍能打平成本的最低價格。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入買家購買商品所支付的<strong>商品價格</strong>。</li>
    <li>輸入向買家<strong>收取的運費</strong>；若免運費則填 0。</li>
    <li>輸入<strong>你的成本</strong>：材料、包裝，以及你支付的郵資。</li>
    <li>在<strong>設定</strong>中選擇你的<strong>商店所在國家</strong>，以及這筆銷售是否來自<strong>站外廣告</strong>。</li>
    <li>查看你的利潤、利潤率、各項費用與損益兩平價格。這些數值會隨著你輸入即時更新。</li>
</ol>

<h2>Etsy 費用速覽</h2>
<table>
    <thead>
        <tr><th>費用</th><th>費率</th><th>計費基準</th></tr>
    </thead>
    <tbody>
        <tr><td>刊登費</td><td>0.20 USD</td><td>每售出一件商品</td></tr>
        <tr><td>交易手續費</td><td>6.5%</td><td>商品價格 + 運費</td></tr>
        <tr><td>付款處理費（美國、加拿大、澳洲）</td><td>3% + 0.25</td><td>訂單總額</td></tr>
        <tr><td>付款處理費（英國）</td><td>4% + 0.20</td><td>訂單總額</td></tr>
        <tr><td>付款處理費（歐盟）</td><td>4% + 0.30</td><td>訂單總額</td></tr>
        <tr><td>站外廣告</td><td>15%；年銷售額超過 10,000 USD 的商店為 12%</td><td>來自廣告的訂單，每筆訂單上限 100</td></tr>
    </tbody>
</table>
<p>不包含法規營運費、貨幣轉換費與銷售稅。</p>

<h2>計算範例</h2>
<p>一間美國商店以 25.00 售出一件商品，並收取 5.00 運費。材料、包裝與郵資成本為 12.00。Etsy 費用合計 3.30，約佔訂單的 11%，因此利潤為 14.70。</p>
<x-calculator-example :tool="$tool" />

<h2>讓每筆銷售多留一點利潤的小技巧</h2>
<ul>
    <li>Etsy 也會對運費收取費用，因此請把實際郵資計入<strong>你的成本</strong>。</li>
    <li>定價前，先開啟站外廣告確認你的利潤率。</li>
    <li>切勿將價格訂在損益兩平價格以下，否則每筆銷售都會虧損。</li>
</ul>
