{{-- markdown-table-generator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>スプレッドシートからMarkdownの表を作成</h2>
<p>Markdownの表を手で書くのは時間がかかり、間違えやすいものです。ExcelやGoogleスプレッドシートのセルをコピーして貼り付けると、テキストでもそろって見え、GitHubできれいに表示される表になります。</p>

<h2>できること</h2>
<ul>
    <li>スプレッドシートのセルやCSVを貼り付けられます。</li>
    <li>列幅をそろえて、テキストのままでも読みやすくします。</li>
    <li>列を左・中央・右揃えにできます。</li>
    <li>セル内の <code>|</code> をエスケープします。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>スプレッドシートのセルをコピーして入力欄に貼り付けます。</li>
    <li>配置と、1行目を見出しにするかを選びます。</li>
    <li>MarkdownをREADME、Issue、メモにコピーします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
