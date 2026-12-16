{{-- toml-to-json page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOMLをJSONに変換</h2>
<p>JSONしか扱えないコードからTOMLの設定を読みたいときや、Cargo.toml、pyproject.tomlをデータとして確認したいときに。TOMLを貼り付けると整形済みのJSONになります。</p>

<h2>できること</h2>
<ul>
    <li>テーブル、入れ子のテーブル、テーブルの配列を変換します。</li>
    <li>TOMLの日付と時刻をISO 8601の文字列にします。</li>
    <li>エラーを行と列で表示します。</li>
    <li>JSONのインデントをスペース2つ・4つ・タブから選べます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にTOMLを貼り付けるか、<code>.toml</code> ファイルを開きます。</li>
    <li>インデントを選びます。</li>
    <li>JSONをコピーまたはダウンロードします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
