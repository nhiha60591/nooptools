{{-- json-viewer page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSONをツリーで表示</h2>
<p>長いAPIレスポンスや設定ファイルは、そのままでは読みにくいものです。ここに貼り付ければ、データをツリーとして閲覧できます。必要な部分だけを開き、キーや値を検索し、任意の項目の正確なパスをコピーできます。</p>

<h2>このJSONビューアーでできること</h2>
<ul>
    <li>オブジェクトや配列を開閉したり、すべてを一度に展開・折りたたみしたりできます。</li>
    <li>各オブジェクトと配列の要素数を <code>{4}</code> や <code>[3]</code> のように表示します。</li>
    <li>キーと値を検索できます。一致した項目は強調表示され、ツリーが自動で開きます。</li>
    <li>行をクリックすると <code>$.employees.employee[0].firstName</code> のようなパスが表示され、そのままコードで使えます。</li>
    <li>文字列の値に含まれるリンクをワンクリックで開けます。</li>
    <li>整形済みのJSONをコピー・ダウンロードできます。キーの並べ替えも可能です。</li>
</ul>

<h2>JSONを表示する方法</h2>
<ol>
    <li>入力欄にJSONを貼り付けるか、「ファイルを開く」をクリックします。</li>
    <li>右側のツリーを閲覧します。矢印をクリックするとノードを開閉できます。</li>
    <li>検索ボックスに入力して、キーや値を探します。</li>
    <li>行をクリックし、「パスをコピー」でドキュメント内の位置をコピーします。</li>
</ol>

<h2>ツリーの見方</h2>
<table>
    <thead><tr><th>表示</th><th>意味</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>キーが3つあるオブジェクト。</td></tr>
        <tr><td><code>tags [2]</code></td><td>要素が2つある配列。番号は0から始まります。</td></tr>
        <tr><td><code>"text"</code></td><td>文字列。</td></tr>
        <tr><td><code>42</code>、<code>true</code>、<code>null</code></td><td>数値、真偽値、空の値。</td></tr>
    </tbody>
</table>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
