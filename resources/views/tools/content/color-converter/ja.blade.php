{{-- color-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HEX・RGB・HSL・OKLCHのカラーコード変換</h2>
<p>よく使われるCSS形式の色を貼り付けると、ほかのすべての形式に変換し、色見本も表示します。デザインファイル、ブランドガイド、CSSでそれぞれ形式が違うときに便利です。</p>

<h2>このカラーコード変換ツールでできること</h2>
<ul>
    <li>HEX（<code>#3b82f6</code>、<code>#38f</code>）、RGB、HSL、OKLCHを入力できます。</li>
    <li>透明度も保ちます。<code>#3b82f680</code>のようなアルファ付きの色は、すべての形式でアルファを残します。</li>
    <li>結果を最新のCSSカラー構文でコピーできます。</li>
</ul>

<h2>色を変換する方法</h2>
<ol>
    <li>入力欄に色を貼り付けます。</li>
    <li>色見本を確認し、出力欄から必要な形式をコピーします。</li>
</ol>

<h2>どのカラー形式を使うべき？</h2>
<table>
    <thead><tr><th>形式</th><th>向いている用途</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>最も短い書き方で、どこでも使えます</td></tr>
        <tr><td>RGB</td><td>赤・緑・青のチャンネルを直接扱うとき</td></tr>
        <tr><td>HSL</td><td>色を手作業で明るく、暗く、くすませたいとき</td></tr>
        <tr><td>OKLCH</td><td>明るさの段階が目で見て均等に見えるカラーパレット</td></tr>
    </tbody>
</table>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
