{{-- compound-interest-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>お金が増えていく様子を確認しましょう</h2>
<p>初期金額、毎月の積立額、年利、積立を続ける年数を入力してください。最終残高、そのうち利息が占める金額、選択した複利計算での実効年利がわかります。</p>

<h2>使い方</h2>
<ol>
    <li><strong>元本</strong>と<strong>毎月の積立額</strong>を入力します。</li>
    <li><strong>年利</strong>と<strong>年数</strong>を入力します。</li>
    <li><strong>設定</strong>で、利息を複利計算する頻度を選びます。</li>
    <li>結果を確認します。入力するたびに自動で更新されます。</li>
</ol>

<h2>計算式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>計算式</th></tr>
    </thead>
    <tbody>
        <tr><td>月ごとの成長率 (g)</td><td>(1 + 年利 ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>最終残高</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>実効年利</td><td>(1 + 年利 ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>受取利息</td><td>最終残高 − P − C × n</td></tr>
    </tbody>
</table>
<p>Pは元本、Cは毎月の積立額、nは月数、kは1年あたりの複利計算の回数(1、4、12、365)です。</p>

<h2>計算例</h2>
<p>元本10,000.00から始めて、年利7%・月次複利で毎月200.00を積み立てると、10年後には54,713.58になります。積立総額は34,000.00なので、20,713.58が利息です。</p>
<x-calculator-example :tool="$tool" />

<h2>時間が大きな力になります</h2>
<p>利息にも利息がつくため、時間が長くなるほど増え方は加速します。上の例で10年ではなく20年続けると、追加で積み立てる金額は24,000.00だけなのに、結果は2倍以上になります。複利の頻度よりも、早く始めることのほうが重要です。</p>
