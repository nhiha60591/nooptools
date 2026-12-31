{{-- html-entities page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>コードや記号をHTMLで安全に表示する</h2>
<p>ブログ記事にコードサンプルを載せたいときや、<code>&amp;amp;</code> や <code>&amp;#39;</code> などのコードだらけになったテキストを整えたいときに使えるツールです。</p>

<h2>例</h2>
<x-tool-example :tool="$tool" />

<h2>よく使うHTMLエンティティ</h2>
<table>
    <thead>
        <tr><th>文字</th><th>エンティティ</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>改行しないスペース</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>アクセント付き文字もエンコードが必要?</h2>
<p>通常のページでは不要です。UTF-8で保存されていれば、é などの文字はそのまま正しく表示されます。エンコードが必要なのは、文字化けしてしまう古いシステムやメールの場合だけです。</p>
