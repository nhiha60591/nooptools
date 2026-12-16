{{-- excel-to-html page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>セルをHTMLテーブルに変換</h2>
<p>Excel、Googleスプレッドシート、Numbersで範囲をコピーしてここに貼り付けると、ページやメール、CMSに使えるきれいなHTMLテーブルがプレビュー付きで得られます。</p>

<h2>この変換ツールでできること</h2>
<ul>
    <li>スプレッドシートのセル（タブ区切り）をそのまま貼り付けるか、CSVを使えます。</li>
    <li>1行目を <code>&lt;th&gt;</code> の見出しにするか選べます。</li>
    <li>セル内の改行は <code>&lt;br&gt;</code> として残ります。</li>
    <li>特殊文字はエスケープされるので安全です。</li>
</ul>

<h2>ExcelをHTMLに変換する方法</h2>
<ol>
    <li>スプレッドシートでセルを選択してコピーします。</li>
    <li>入力欄に貼り付けます。</li>
    <li>1行目を見出しにするかを選びます。</li>
    <li>HTMLをコピーするか、ファイルとしてダウンロードします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
