{{-- json-to-toml page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSONをTOMLに変換</h2>
<p>設定ファイルはTOMLで必要なのに、データがJSONしかない場合に。ここに貼り付けると、入れ子のオブジェクトはTOMLのテーブルに、オブジェクトのリストはテーブルの配列になります。</p>

<h2>できること</h2>
<ul>
    <li>入れ子のオブジェクトを <code>[テーブル]</code> にします。</li>
    <li>オブジェクトのリストを <code>[[テーブルの配列]]</code> にします。</li>
    <li>TOMLが対応していないnull値は省きます。</li>
    <li>結果を <code>.toml</code> ファイルとしてダウンロードできます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にJSONオブジェクトを貼り付けます。</li>
    <li>TOMLの出力を確認します。</li>
    <li>コピーまたはダウンロードします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
