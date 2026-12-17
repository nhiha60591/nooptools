{{-- markdown-table-generator page content (ta). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>スプレッドシートからMarkdownテーブルを作成</h2>
<p>Markdownのテーブルを手で書くのは時間がかかり、間違えやすいものです。ExcelやGoogle Sheetsからセルをコピーしてここに貼り付ければ、プレーンテキストで揃い、GitHubでも正しく表示されるテーブルが得られます.</p>

<h2>このツールでできること</h2>
<ul>
    <li>スプレッドシートのセルやCSVを貼り付けられます。</li>
    <li>列の幅を揃え、プレーンテキストでも読みやすいテーブルにします。</li>
    <li>列を左揃え、中央揃え、右揃えから選べます。</li>
    <li>セル内の <code>|</code> 文字をエスケープします。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>スプレッドシートからセルをコピーし、入力欄に貼り付けます。</li>
    <li>配置と、最初の行をヘッダーにするかどうかを選びます。</li>
    <li>生成されたMarkdownをREADME、Issue、メモなどにコピーします。</li>
</ol>

<h2>例</h2>
<x-tool-example :tool="$tool" />
