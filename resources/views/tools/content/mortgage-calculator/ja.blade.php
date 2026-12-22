{{-- mortgage-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>毎月の住居費の総額</h2>
<p>住宅ローンの返済額は、借入そのものだけではありません。物件価格、頭金、金利、返済期間を入力し、固定資産税、住宅保険料、管理費(HOA)を加えると、毎月実際に支払う金額がわかります。</p>

<h2>使い方</h2>
<ol>
    <li><strong>物件価格</strong>と、その何パーセントにあたるか(<strong>頭金</strong>)を入力します。</li>
    <li><strong>年利</strong>と<strong>ローン期間(年)</strong>を入力します。</li>
    <li>年間の<strong>固定資産税</strong>と<strong>住宅保険料</strong>、月額の<strong>HOA会費</strong>があれば入力します。元金と利息だけを確認したい場合は0のままにします。</li>
    <li>結果を確認します。入力するたびに自動で更新されます。</li>
</ol>

<h2>計算式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>計算式</th></tr>
    </thead>
    <tbody>
        <tr><td>借入額(P)</td><td>物件価格 − 頭金</td></tr>
        <tr><td>元金と利息</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>毎月の返済額</td><td>元金と利息 + (固定資産税 + 保険料) ÷ 12 + HOA会費</td></tr>
        <tr><td>利息総額</td><td>元金と利息 × n − P</td></tr>
    </tbody>
</table>
<p>rは月利(年利 ÷ 12)、nは毎月の返済回数(年数 × 12)です。</p>

<h2>計算例</h2>
<p>400,000.00の住宅を頭金20%で購入すると、借入額は320,000.00です。年利6.5%、30年返済の場合、元金と利息は毎月2,022.62になります。年間の固定資産税が4,800.00、住宅保険料が1,500.00なら、毎月の返済額の合計は2,547.62です。</p>
<x-calculator-example :tool="$tool" />

<h2>申し込む前に</h2>
<ul>
    <li><strong>PMI。</strong>頭金が20%未満の場合、貸し手は民間住宅ローン保険(PMI)を加えることがよくあります。その年間費用を住宅保険料の欄に加えてください。</li>
    <li><strong>諸費用。</strong>契約時にかかる費用は通常、借入額の2〜5%で、毎月の返済額には含まれません。</li>
    <li><strong>返済期間。</strong>15年ローンは30年ローンより毎月の返済額が高くなりますが、利息総額は大幅に少なくなります。</li>
</ul>
