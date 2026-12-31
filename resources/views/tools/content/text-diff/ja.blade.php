{{-- text-diff page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>2つのテキストの差分を見つける</h2>
<p>契約書、記事、リスト、コードなどの2つのバージョンを比較できます。追加された行と削除された行は色分けされ、変更された単語もはっきり表示されます。</p>

<h2>2つのテキストを比較する方法</h2>
<ol>
    <li>1つ目のバージョンを<strong>元のテキスト</strong>に貼り付けます。</li>
    <li>2つ目のバージョンを<strong>変更後のテキスト</strong>に貼り付けます。</li>
    <li><strong>大文字と小文字を区別しない</strong>または<strong>空白を無視</strong>をオンにすると、細かな違いを非表示にできます。</li>
    <li>結果を確認するか、.diff ファイルとしてダウンロードします。</li>
</ol>

<h2>結果の見方</h2>
<table>
    <thead>
        <tr><th>記号</th><th>意味</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>元のテキストにだけある行</td></tr>
        <tr><td><code>+</code></td><td>変更後のテキストにだけある行</td></tr>
        <tr><td>記号なし</td><td>両方にある行</td></tr>
    </tbody>
</table>
<p>編集された行は2回表示されます。1回は削除された行として、もう1回は追加された行としてです。左側の数字は、それぞれのテキストでの行番号です。</p>
