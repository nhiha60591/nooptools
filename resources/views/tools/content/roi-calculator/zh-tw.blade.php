{{-- roi-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>值得投資嗎?</h2>
<p>投資報酬率(ROI)顯示一項投資相較於成本賺了多少。輸入投入金額與回收金額,即可查看獲利、ROI 與資金倍數。再填入持有時間,就能查看年化 ROI,方便比較持有期間長短不同的投資。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入<strong>投入金額</strong>,請包含手續費。</li>
    <li>輸入<strong>回收金額</strong>:賣出價格或目前價值,再加上期間領取的所有收益。</li>
    <li>選擇性輸入<strong>持有年數</strong>。</li>
    <li>查看結果,結果會隨著輸入即時更新。</li>
</ol>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>獲利</td><td>回收金額 − 投入金額</td></tr>
        <tr><td>ROI</td><td>(回收金額 − 投入金額) ÷ 投入金額</td></tr>
        <tr><td>年化 ROI</td><td>(回收金額 ÷ 投入金額)<sup>1 ÷ 年數</sup> − 1</td></tr>
        <tr><td>資金倍數</td><td>回收金額 ÷ 投入金額</td></tr>
    </tbody>
</table>

<h2>計算範例</h2>
<p>您投入 10,000.00,3 年後回收 15,000.00。獲利為 5,000.00,ROI 為 50%,年化 ROI 為每年 14.47%。</p>
<x-calculator-example :tool="$tool" />

<h2>為什麼年化 ROI 很重要</h2>
<p>50% 的報酬聽起來比 30% 更好,但如果前者花了十年,後者只花兩年,結論就不同了。年化 ROI 能把兩者換算成相同的年度基準:10 年報酬 50% 約為每年 4.1%,而 2 年報酬 30% 約為每年 14%。</p>
