{{-- loan-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>貸款到底要花多少錢</h2>
<p>輸入貸款金額、年利率和還款期間，就能看到每月還款額、總利息、總還款額，以及貸款何時還清。再加上每月額外還款，還能知道可以提早多久還清、省下多少利息。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入<strong>貸款金額</strong>。</li>
    <li>輸入貸款方案上的<strong>年利率</strong>。</li>
    <li>在<strong>設定</strong>中選擇貸款期間以年或月為單位，再輸入<strong>貸款期間</strong>。</li>
    <li>也可以選擇性輸入<strong>每月額外還款</strong>。</li>
    <li>查看結果。結果會隨著輸入即時更新。</li>
</ol>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>月利率 (r)</td><td>年利率 ÷ 12</td></tr>
        <tr><td>每月還款額</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>總還款額</td><td>每月還款額 × n</td></tr>
        <tr><td>總利息</td><td>總還款額 − P</td></tr>
    </tbody>
</table>
<p>P 為貸款金額，n 為每月還款的期數。若有額外還款，貸款會按月逐期還清：每個月的利息按剩餘本金計算，其餘的還款金額則用來減少本金。</p>

<h2>計算範例</h2>
<p>貸款 20,000.00，年利率 6.5%，期間 5 年，每月還款額為 391.32。60 期共還款 23,479.38，其中 3,479.38 為利息。</p>
<x-calculator-example :tool="$tool" />

<h2>減少利息支出的方法</h2>
<ul>
    <li><strong>每月多還一點。</strong>以上方範例來說，每月額外還款 100.00，可提早 13 個月還清，並省下 823.87 的利息。</li>
    <li><strong>選擇較短的期間。</strong>每月還款額會較高，但利息累積的時間較短。</li>
    <li><strong>比較利率。</strong>對於金額較大或期間較長的貸款，即使只差半個百分點，影響也相當可觀。</li>
</ul>
<p>請向貸款機構確認，額外還款是否會用來償還本金，以及是否需要支付提前還款的違約金。</p>
