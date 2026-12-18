{{-- ebay-fee-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>計算您的 eBay 手續費與利潤</h2>
<p>eBay 會針對整筆訂單收取成交手續費,另外還有一筆小額的每筆訂單費用;如果您推廣商品刊登,還會收取廣告費用。輸入一筆交易,即可查看所有費用以及您實際賺到的金額。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入<strong>商品價格</strong>以及向買家<strong>收取的運費</strong>。</li>
    <li>輸入<strong>您的成本</strong>,包括商品、包裝與郵資。</li>
    <li>在<strong>設定</strong>中,確認您所屬類別的<strong>成交手續費 (%)</strong>,並設定<strong>推廣廣告費率 (%)</strong>;若不投放廣告,請填 0。</li>
    <li>查看結果。結果會隨著您輸入即時更新。</li>
</ol>

<h2>eBay 手續費一覽(美國)</h2>
<table>
    <thead>
        <tr><th>費用</th><th>費率</th><th>計費基礎</th></tr>
    </thead>
    <tbody>
        <tr><td>成交手續費,大多數類別</td><td>13.6%</td><td>商品價格 + 運費,最高 7,500</td></tr>
        <tr><td>超過 7,500 的成交手續費</td><td>2.35%</td><td>超過 7,500 的部分</td></tr>
        <tr><td>每筆訂單費用</td><td>0.30,超過 10 則為 0.40</td><td>每筆訂單</td></tr>
        <tr><td>Promoted Listings</td><td>您設定的廣告費率</td><td>來自推廣刊登的訂單</td></tr>
    </tbody>
</table>
<p>eBay 也會對銷售稅收取成交手續費,此計算機並未包含這部分。商店賣家與高評價賣家可能享有較低的費率。</p>

<h2>計算範例</h2>
<p>一件商品售價 50.00,另收運費 10.00,成本為 20.00。成交手續費為 8.16,每筆訂單費用為 0.40,最後利潤為 31.44。</p>
<x-calculator-example :tool="$tool" />

<h2>讓每筆銷售多賺一點的小技巧</h2>
<ul>
    <li>eBay 會對運費一併收取手續費,所以運費請依實際郵資收取。</li>
    <li>查詢您所屬類別的費率,有些類別比 13.6% 更低或更高。</li>
    <li>試試不同的廣告費率,看看您能負擔多少推廣費用。</li>
</ul>
