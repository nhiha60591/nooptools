{{-- uuid-generator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUIDとULIDの生成</h2>
<p>データベースの行、APIリソース、ファイル、テストデータ用の一意なIDを作成します。一度に最大500個まで生成し、1行に1つずつのリストとしてコピーできます。</p>

<h2>この生成ツールでできること</h2>
<ul>
    <li>ランダムなUUID v4、時刻順に並ぶUUID v7、ULIDを生成できます。</li>
    <li>一度に1～500個のIDを、小文字または大文字で作成できます。</li>
    <li>IDはブラウザの安全な乱数生成器から作られます。</li>
</ul>

<h2>UUIDを生成する方法</h2>
<ol>
    <li>種類と個数を選びます。</li>
    <li>「生成」をクリックすると、新しいIDが作られます。</li>
    <li>リストをコピーするか、テキストファイルとしてダウンロードします。</li>
</ol>

<h2>UUID v4、UUID v7、ULIDの違い</h2>
<table>
    <thead><tr><th>種類</th><th>例</th><th>向いている用途</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>順序が重要でない一般的な用途</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>データベースの主キー。新しいIDが古いIDの後に並ぶため、インデックスが速いまま保たれます</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>短く並べ替え可能で、読みやすくURLにも使いやすいID</td></tr>
    </tbody>
</table>
