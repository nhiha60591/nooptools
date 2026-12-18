{{-- profit-margin-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>利益率・マークアップ・販売価格をまとめて計算</h2>
<p>原価と販売価格を入力すると、利益・利益率・マークアップがわかります。目標の利益率やマークアップから、適切な販売価格を求めることもできます。</p>

<h2>使い方</h2>
<ol>
    <li><strong>設定</strong>の<strong>モード</strong>を選びます。</li>
    <li>商品の<strong>原価</strong>を入力します。</li>
    <li>モードに応じて、<strong>販売価格</strong>、<strong>目標利益率</strong>、<strong>目標マークアップ</strong>のいずれかを入力します。</li>
    <li>結果を確認します。入力に合わせて自動で更新されます。</li>
</ol>

<h2>計算式</h2>
<table>
    <thead>
        <tr><th>結果</th><th>計算式</th></tr>
    </thead>
    <tbody>
        <tr><td>利益</td><td>価格 − 原価</td></tr>
        <tr><td>利益率</td><td>(価格 − 原価) ÷ 価格</td></tr>
        <tr><td>マークアップ</td><td>(価格 − 原価) ÷ 原価</td></tr>
        <tr><td>利益率から求める価格</td><td>原価 ÷ (1 − 利益率)</td></tr>
        <tr><td>マークアップから求める価格</td><td>原価 × (1 + マークアップ)</td></tr>
    </tbody>
</table>

<h2>計算例</h2>
<p>原価が40.00、販売価格が100.00の商品の場合、利益は60.00、利益率は60%、マークアップは150%になります。</p>
<x-calculator-example :tool="$tool" />

<h2>利益率とマークアップの違い</h2>
<p>同じ価格でも、利益率は常にマークアップより低くなります。マークアップ50%は利益率に直すと33.33%にしかなりません。価格の目標がどちらを指しているのか、必ず確認しましょう。</p>
