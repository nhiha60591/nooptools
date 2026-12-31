{{-- code-minifier page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ファイルを軽くして、ページを高速に</h2>
<p>コメントやインデントは人がコードを読むときには役立ちますが、ブラウザーには必要ありません。取り除くとファイルサイズが小さくなり、ダウンロードするデータ量を減らせます。</p>

<h2>コードを圧縮（ミニファイ）する方法</h2>
<ol>
    <li>HTML、CSS、JavaScript のいずれかを選びます。</li>
    <li>コードを貼り付けるか、ファイルを開きます。</li>
    <li>結果をコピーまたはダウンロードします。サイズは各ペインの下に表示されます。</li>
</ol>

<h2>例</h2>
<x-tool-example :tool="$tool" />

<h2>そのまま残るもの</h2>
<ul>
    <li><code>&lt;pre&gt;</code> と <code>&lt;textarea&gt;</code> の中のテキスト（空白がそのまま表示されるため）</li>
    <li><code>/*!</code> で始まるライセンスコメント</li>
    <li>HTML ページ内のスタイルとスクリプト（これらも圧縮されます）</li>
</ul>
