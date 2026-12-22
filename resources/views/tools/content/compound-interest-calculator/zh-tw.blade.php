{{-- compound-interest-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>看著你的錢慢慢成長</h2>
<p>輸入起始金額、每月投入的金額、利率以及儲蓄的年數，就能看到最終餘額、其中有多少是利息，以及依你選擇的複利方式計算出的有效年利率。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入<strong>起始金額</strong>與<strong>每月投入金額</strong>。</li>
    <li>輸入<strong>年利率</strong>與<strong>年數</strong>。</li>
    <li>在<strong>設定</strong>中選擇利息的複利頻率。</li>
    <li>查看結果，結果會隨著你的輸入即時更新。</li>
</ol>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>每月成長倍數 (g)</td><td>(1 + rate ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>最終餘額</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>有效年利率</td><td>(1 + rate ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>累積利息</td><td>最終餘額 − P − C × n</td></tr>
    </tbody>
</table>
<p>P 為起始金額，C 為每月投入金額，n 為月數，k 為每年的複利次數（1、4、12 或 365）。</p>

<h2>計算範例</h2>
<p>起始金額 10,000.00，每月投入 200.00，年利率 7%，每月複利，10 年後會有 54,713.58。你總共投入 34,000.00，因此其中 20,713.58 是利息。</p>
<x-calculator-example :tool="$tool" />

<h2>時間是最大的助力</h2>
<p>利息會再產生利息，所以時間拉得越長，成長就越快。以上述數字為例，存 20 年而不是 10 年，結果會成長超過一倍，但你只多投入了 24,000.00。及早開始，比複利頻率更重要。</p>
