{{-- javascript-validator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JavaScriptの構文チェック</h2>
<p>括弧やカンマが1つ抜けるだけでページ全体が動かなくなることがあります。スクリプト、チケットに貼られたコード片、JavaScriptで書かれた設定ファイルを貼り付けると、構文がおかしい場所を正確に示します。</p>

<h2>できること</h2>
<ul>
    <li>クラス、async/await、オプショナルチェーン、モジュールなど最新のJavaScriptをチェックします。</li>
    <li>モジュール（import/export）を自動判定するか、モジュール／スクリプトを選べます。</li>
    <li>エラーの行・列と位置を示すマークを表示します。</li>
    <li>コードは解析するだけで実行しないので安全です。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にJavaScriptを貼り付けるか、<code>.js</code> ファイルを開きます。</li>
    <li>コードの種類は自動判定のままにするか、モジュールかスクリプトを選びます。</li>
    <li>表示された行を直して再度チェックします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
