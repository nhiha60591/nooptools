{{-- data-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON・YAML・XML・CSVの相互変換</h2>
<p>スクリプトを書かずにデータの形式を変換できます。APIのJSONレスポンスを設定ファイル用のYAMLに、CSVのエクスポートをアプリ用のJSONに、XMLフィードを扱いやすいJSONに変換できます。</p>

<h2>この変換ツールでできること</h2>
<ul>
    <li>JSON、YAML、XML、CSVを、どの方向にも変換できます。</li>
    <li>「入れ替え」をクリックすると、出力を入力に戻して変換方向を逆にします。</li>
    <li>CSVやXMLの数値とtrue/falseは、JSONやYAMLでは本来の数値と真偽値になります。</li>
    <li>CSVの形式が正しくない場合は、行番号付きのわかりやすいエラーを表示します。</li>
    <li>結果を適切な拡張子でダウンロードできます。</li>
</ul>

<h2>データを変換する方法</h2>
<ol>
    <li>入力欄にデータを貼り付けるか、「ファイルを開く」をクリックします。</li>
    <li>「変換元」と「変換先」の形式を選びます。</li>
    <li>結果をコピーするか、ダウンロードします。</li>
</ol>

<h2>どの形式を使うべき？</h2>
<table>
    <thead><tr><th>形式</th><th>向いている用途</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIやWebアプリ</td></tr>
        <tr><td>YAML</td><td>Docker Compose、Kubernetes、CIパイプラインなど、人が編集する設定ファイル</td></tr>
        <tr><td>XML</td><td>古いAPI、フィード、属性を持つドキュメント</td></tr>
        <tr><td>CSV</td><td>ExcelやGoogleスプレッドシートで扱う表</td></tr>
    </tbody>
</table>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
