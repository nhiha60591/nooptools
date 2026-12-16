{{-- timestamp-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unixタイムスタンプと日付の変換</h2>
<p>Unixタイムスタンプは、1970年1月1日00:00（UTC）からの経過秒数です。短く、タイムゾーンに左右されないため、ログ、データベース、APIでよく使われます。このツールはタイムスタンプを読める日付に、日付をタイムスタンプに変換します。</p>

<h2>この変換ツールでできること</h2>
<ul>
    <li>Unix秒、Unixミリ秒、または<code>2026-01-31T09:00:00Z</code>のような日付を貼り付けられます。</li>
    <li>秒、ミリ秒、ISO 8601、UTC、お使いのタイムゾーンでの時刻をまとめて確認できます。</li>
    <li>その時刻が今から何日前か、あと何日後かもわかります。</li>
</ul>

<h2>タイムスタンプを変換する方法</h2>
<ol>
    <li>入力欄にタイムスタンプか日付を貼り付けます。「サンプル」で試すこともできます。</li>
    <li>出力欄ですべての形式を確認し、必要なものをコピーします。</li>
</ol>

<h2>タイムスタンプの形式</h2>
<table>
    <thead><tr><th>形式</th><th>例</th><th>主な利用先</th></tr></thead>
    <tbody>
        <tr><td>Unix秒（10桁）</td><td><code>1767225600</code></td><td>多くのデータベース、PHP、Python、JWT</td></tr>
        <tr><td>Unixミリ秒（13桁）</td><td><code>1767225600000</code></td><td>JavaScript、Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API</td></tr>
    </tbody>
</table>
