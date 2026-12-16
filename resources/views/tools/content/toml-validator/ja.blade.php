{{-- toml-validator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML設定ファイルを検証</h2>
<p>TOMLはCargo、pyproject.toml、Hugoなど多くのツールの設定形式です。引用符が1つ欠けたりキーが重複したりするだけでビルドが止まります。ここに貼り付ければすぐに問題が見つかります。</p>

<h2>できること</h2>
<ul>
    <li>TOML 1.0に沿って構文をチェックします。</li>
    <li>最初のエラーの行と列を表示します。</li>
    <li>キーの重複、不正な日付、閉じていない文字列や配列を検出します。</li>
    <li>有効な場合はテーブルとキーの数を表示します。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にTOMLを貼り付けるか、<code>.toml</code> ファイルを開きます。</li>
    <li>結果を確認します。有効か、エラーの行と列が表示されます。</li>
    <li>該当行を直して再度チェックします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
