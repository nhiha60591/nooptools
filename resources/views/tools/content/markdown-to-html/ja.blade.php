{{-- markdown-to-html page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MarkdownをHTMLに変換</h2>
<p>Markdownで書いた文章を、CMS、メールテンプレート、Webページに貼り付けられるきれいなHTMLに変換します。入力に合わせて、仕上がりをライブプレビューで確認できます。</p>

<h2>この変換ツールでできること</h2>
<ul>
    <li>GitHub形式のMarkdownを変換できます。見出し、リスト、リンク、画像、表、タスクリスト、コードブロックに対応しています。</li>
    <li>エディタの下に、変換後のHTMLのライブプレビューを表示します。</li>
    <li><code>.md</code>ファイルを開き、結果を<code>.html</code>ファイルとしてダウンロードできます。</li>
</ul>

<h2>MarkdownをHTMLに変換する方法</h2>
<ol>
    <li>入力欄にMarkdownを入力または貼り付けるか、「ファイルを開く」をクリックします。</li>
    <li>プレビューで結果を確認します。</li>
    <li>HTMLをコピーするか、ダウンロードします。</li>
</ol>

<h2>Markdown早見表</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># 見出し</code></td><td><code>&lt;h1&gt;見出し&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**太字**</code></td><td><code>&lt;strong&gt;太字&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*斜体*</code></td><td><code>&lt;em&gt;斜体&lt;/em&gt;</code></td></tr>
        <tr><td><code>[テキスト](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;テキスト&lt;/a&gt;</code></td></tr>
        <tr><td><code>- 項目</code></td><td><code>&lt;ul&gt;&lt;li&gt;項目&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`コード`</code></td><td><code>&lt;code&gt;コード&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>逆方向の変換には<a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTMLをMarkdownに変換</a>ツールをご利用ください。</p>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
