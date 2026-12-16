{{-- json-formatter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSONの整形・検証・圧縮</h2>
<p>APIレスポンス、ログ、設定ファイルのJSONを貼り付けると、インデント付きの読みやすい形で表示します。JSONが正しいかどうかも検証し、壊れている箇所を教えてくれます。</p>

<h2>このJSON整形ツールでできること</h2>
<ul>
    <li>スペース2つ、スペース4つ、タブでJSONを整形できます。</li>
    <li>JSONを1行に圧縮して、通信量や保存容量を減らせます。</li>
    <li>オブジェクトのキーをアルファベット順に並べ替え、2つのドキュメントを比較しやすくします。</li>
    <li>構文エラーをすぐに見つけられます。エラーメッセージに行と列が表示されます。</li>
    <li>パソコンの<code>.json</code>ファイルを開き、結果をダウンロードできます。</li>
</ul>

<h2>JSONを整形する方法</h2>
<ol>
    <li>入力欄にJSONを貼り付けるか、「ファイルを開く」をクリックします。</li>
    <li>「整形」または「圧縮」と、インデントを選びます。</li>
    <li>キーをアルファベット順にしたい場合は「キーを並べ替え」をオンにします。</li>
    <li>結果をコピーするか、<code>.json</code>ファイルとしてダウンロードします。</li>
</ol>

<h2>よくあるJSONのエラー</h2>
<table>
    <thead><tr><th>エラー</th><th>直し方</th></tr></thead>
    <tbody>
        <tr><td>末尾のカンマ：<code>[1, 2,]</code></td><td>最後の要素の後ろのカンマを削除します。</td></tr>
        <tr><td>シングルクォート：<code>{'a': 1}</code></td><td>キーと文字列にはダブルクォートを使います。</td></tr>
        <tr><td>クォートのないキー：<code>{a: 1}</code></td><td>すべてのキーをダブルクォートで囲みます。</td></tr>
        <tr><td>コメント：<code>// メモ</code></td><td>削除します。JSONではコメントを書けません。</td></tr>
    </tbody>
</table>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
