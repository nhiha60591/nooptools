{{-- inches-to-pixels page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>インチをピクセルに変換</h2>
<p>4×6インチの写真は300DPIで何ピクセル？1200pxの画像は何インチで印刷される？値とDPIを入力すれば分かります。</p>

<h2>できること</h2>
<ul>
    <li>インチ→ピクセル、ピクセル→インチを変換します。</li>
    <li>画面は96、印刷は300など、任意のDPIを使えます。</li>
    <li>1行に1つずつ、複数の値をまとめて変換できます。</li>
    <li><code>in</code>、<code>"</code>、<code>px</code> などの単位を付けても無視されます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>DPIを設定します。</li>
    <li>値を1行に1つずつ入力します。</li>
    <li>逆方向に変換するには「入れ替え」を使います。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
