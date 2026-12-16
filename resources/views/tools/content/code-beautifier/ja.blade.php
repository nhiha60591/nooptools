{{-- code-beautifier page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML・CSS・JavaScriptの整形</h2>
<p>圧縮されたコードや乱れたフロントエンドのコードを整えます。HTML、CSS、JavaScriptのインデントを付け直すので、圧縮されたファイルを読んだり、テンプレートをレビューしたり、コミット前にコードを整えたりできます。</p>

<h2>この整形ツールでできること</h2>
<ul>
    <li>HTML、CSS、JavaScriptを整形できます。HTML内の<code>&lt;style&gt;</code>と<code>&lt;script&gt;</code>ブロックも対象です。</li>
    <li>スペース2つ、スペース4つ、タブでインデントできます。</li>
    <li>空行は連続2行まで残します。</li>
    <li>結果を<code>.html</code>、<code>.css</code>、<code>.js</code>の適切な拡張子でダウンロードできます。</li>
</ul>

<h2>コードを整形する方法</h2>
<ol>
    <li>入力欄にコードを貼り付けるか、「ファイルを開く」をクリックします。</li>
    <li>言語とインデントを選びます。</li>
    <li>結果をコピーするか、ダウンロードします。</li>
</ol>

<h2>知っておきたいこと</h2>
<p>整形で変わるのは空白と改行だけなので、コードの動作はまったく変わりません。変数名を戻したり、難読化を解除したりはしません。</p>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
