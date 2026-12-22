{{-- mortgage-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>您的每月完整居住支出</h2>
<p>房貸還款不只是貸款本身。輸入房屋價格、頭期款、利率與貸款年限，再加上房屋稅、住宅保險與管理費，就能知道每個月實際要付多少錢。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入<strong>房屋價格</strong>，以及<strong>頭期款</strong>（以房價的百分比表示）。</li>
    <li>輸入<strong>年利率</strong>與<strong>貸款年限</strong>（年）。</li>
    <li>輸入每年的<strong>房屋稅</strong>與<strong>住宅保險費</strong>，以及每月的<strong>管理費</strong>。若只想查看本金與利息，請保持為 0。</li>
    <li>查看結果。結果會隨著您輸入即時更新。</li>
</ol>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>貸款金額 (P)</td><td>房屋價格 − 頭期款</td></tr>
        <tr><td>本金與利息</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>每月還款金額</td><td>本金與利息 + (房屋稅 + 保險費) ÷ 12 + 管理費</td></tr>
        <tr><td>利息總額</td><td>本金與利息 × n − P</td></tr>
    </tbody>
</table>
<p>r 為月利率（年利率 ÷ 12），n 為月付金的總期數（年數 × 12）。</p>

<h2>計算範例</h2>
<p>一間 400,000.00 的房子，頭期款 20%，貸款金額為 320,000.00。以 6.5% 的利率貸款 30 年，每月本金與利息為 2,022.62。若每年房屋稅為 4,800.00、保險費為 1,500.00，則每月完整還款金額為 2,547.62。</p>
<x-calculator-example :tool="$tool" />

<h2>申請貸款前的注意事項</h2>
<ul>
    <li><strong>房貸保險 (PMI)。</strong>頭期款不足 20% 時，貸款機構通常會加收私人房貸保險。請將其每年費用加入保險費欄位。</li>
    <li><strong>交易費用。</strong>簽約時的各項費用通常為貸款金額的 2–5%，不包含在每月還款金額內。</li>
    <li><strong>貸款年限。</strong>15 年期貸款的每月還款金額比 30 年期高，但利息總額少很多。</li>
</ul>
