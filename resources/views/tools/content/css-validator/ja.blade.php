{{-- css-validator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSSのエラーをチェック</h2>
<p>プロパティ名のタイプミスや誤った値があると、ブラウザーはその行を黙って無視します。このバリデーターは問題を行番号付きで一覧表示するので、公開前に修正できます。</p>

<h2>CSSバリデーターがチェックする内容</h2>
<ul>
    <li><code>color</code> を <code>colr</code> と書いたような不明なプロパティ。</li>
    <li><code>width: 10 px</code> や <code>margin</code> の値が多すぎるなどの無効な値。</li>
    <li>無効なセレクターや、セレクターのないルール。</li>
    <li>括弧の不足や余分、不明な@ルール。</li>
    <li>カスタムプロパティ、ネスト、<code>@layer</code>、<code>@container</code> などの最新CSS。</li>
</ul>

<h2>CSSを検証する方法</h2>
<ol>
    <li>入力欄にスタイルシートを貼り付けるか、<code>.css</code> ファイルを開きます。</li>
    <li>レポートを確認します。各問題に行番号が表示されます。</li>
    <li>エディターで修正し、もう一度貼り付けて確認します。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
