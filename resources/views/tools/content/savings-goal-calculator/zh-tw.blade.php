{{-- savings-goal-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將目標化為每月儲蓄計畫</h2>
<p>無論是買房頭期款、買車,還是緊急預備金,只要輸入您需要的金額、目前已存的金額、利率以及需要用錢的時間,就能知道每個月要存多少錢才能達成目標。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入您的<strong>儲蓄目標</strong>與<strong>目前存款</strong>。</li>
    <li>輸入存款的<strong>年利率</strong>。若是現金,請輸入 0%。</li>
    <li>輸入<strong>達成目標的年數</strong>。</li>
    <li>查看每月存款金額,結果會隨著您輸入即時更新。</li>
</ol>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>每月成長率 (g)</td><td>1 + 利率 ÷ 12</td></tr>
        <tr><td>尚需金額</td><td>目標 − 目前存款 × g<sup>n</sup></td></tr>
        <tr><td>每月存款</td><td>尚需金額 × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n 為月數。若沒有利息,每月存款就是尚需金額 ÷ n。</p>

<h2>計算範例</h2>
<p>若要在 5 年內達成 50,000.00 的目標,目前已有 5,000.00 存款,年利率為 4%,則每月需存入 662.08。您總共存入 39,724.61,利息則帶來 5,275.39。</p>
<x-calculator-example :tool="$tool" />

<h2>讓計畫持之以恆</h2>
<ul>
    <li><strong>自動化。</strong>設定在發薪日自動轉帳,讓錢在您花掉之前就先存下來。</li>
    <li><strong>多給自己一點時間。</strong>多一年的時間,就能降低每月存款金額,也讓利息發揮更大的作用。</li>
    <li><strong>定期檢視。</strong>當利率或存款有變動時,輸入新的數字,讓計畫保持在正軌上。</li>
</ul>
