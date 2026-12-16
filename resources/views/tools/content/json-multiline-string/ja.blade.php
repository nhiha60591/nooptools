{{-- json-multiline-string page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>複数行のテキストをJSONに入れる</h2>
<p>テンプレート、SQLクエリ、メール本文、プロンプトなどをJSONの値に入れたいことはよくあります。JSONの文字列には改行を直接書けないため、エスケープが必要です。テキストを貼り付ければ有効なJSON文字列になります。</p>

<h2>できること</h2>
<ul>
    <li>改行、タブ、引用符、バックスラッシュをエスケープします。</li>
    <li>結果を引用符で囲むか選べます。</li>
    <li>JSON文字列を読みやすいテキストに戻せます。</li>
    <li>どの言語や絵文字もそのまま保ちます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にテキストを貼り付けます。</li>
    <li>エンコードかデコードを選びます。</li>
    <li>結果をJSONにコピーします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
