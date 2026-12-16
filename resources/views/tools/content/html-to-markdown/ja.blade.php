{{-- HTML to Markdown page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTMLをMarkdownに変換</h2>
<p>このツールはHTMLを読みやすいMarkdownに変換します。Webページ、メールテンプレート、CMSのエクスポートを貼り付けるだけで、README、HugoやJekyllなどの静的サイトジェネレーター、Wiki、ドキュメントサイトにそのまま使えるMarkdownが得られます。</p>

<h2>このツールでできること</h2>
<ul>
    <li>見出し、段落、太字、斜体、リンク、画像、引用、コードブロックを変換します。</li>
    <li>入れ子になった箇条書きや番号付きリストを、正しいインデントで保持します。</li>
    <li>CommonMarkとGitHub形式のMarkdown（GFM）を選べます。GFMでは表、取り消し線、タスクリストが使えます。</li>
    <li>パソコンの.htmlファイルを開き、結果をコピーまたは.mdファイルとしてダウンロードできます。</li>
    <li>Windows、macOS、Linux、Android、iOSの最新ブラウザで利用できます。</li>
</ul>

<h2>HTMLをMarkdownに変換する方法</h2>
<ol>
    <li>入力欄にHTMLを貼り付けるか、「ファイルを開く」で.htmlファイルを読み込みます。</li>
    <li>Markdownの形式を選びます。表やタスクリストにはGitHub形式、厳密な標準にはCommonMarkを選びます。</li>
    <li>入力に合わせて、出力欄にMarkdownが表示されます。</li>
    <li>「コピー」でコピーするか、「ダウンロード」で.mdファイルとして保存します。</li>
</ol>

<h2>仕組み</h2>
<p>HTMLは、Webページを表示するのと同じブラウザ内蔵のHTMLパーサーで解析されます。そのため、崩れたマークアップや不完全なマークアップもブラウザと同じように読み取れます。スクリプト、スタイル、フォームは無視され、何かが実行されたりダウンロードされたりすることはありません。</p>
<p>変換はすべてお使いの端末上で行われます。HTMLが当社のサーバーに送信されることはありません。</p>

<h2>変換例</h2>
<x-tool-example :tool="$tool" />
