{{-- regex-tester page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>パターンを使う前にテストしましょう</h2>
<p>正規表現とテキストを入力すると、どの部分に一致するかをすぐに確認できます。一致した部分はハイライト表示され、位置とグループ付きで一覧に表示されます。</p>

<h2>使い方</h2>
<ol>
    <li>スラッシュを付けずにパターンを入力し、必要なフラグをオンにします。</li>
    <li>検索するテキストを貼り付けます。</li>
    <li>必要に応じて<strong>置換後の文字列</strong>を入力すると、置換後のテキストをプレビューできます。</li>
</ol>

<h2>クイックリファレンス</h2>
<table>
    <thead>
        <tr><th>パターン</th><th>一致する内容</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>数字1文字</td></tr>
        <tr><td><code>\w</code></td><td>英字(a~z)、数字、またはアンダースコア1文字</td></tr>
        <tr><td><code>\s</code></td><td>スペース、タブ、または改行</td></tr>
        <tr><td><code>.</code></td><td>改行を除く任意の1文字</td></tr>
        <tr><td><code>a*</code></td><td>0回以上の繰り返し</td></tr>
        <tr><td><code>a+</code></td><td>1回以上の繰り返し</td></tr>
        <tr><td><code>a?</code></td><td>0回または1回</td></tr>
        <tr><td><code>[abc]</code></td><td>これらの文字のいずれか1文字</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code> のように再利用できるグループ</td></tr>
        <tr><td><code>^</code> と <code>$</code></td><td>テキストの先頭と末尾(m フラグを付けると各行の先頭と末尾)</td></tr>
    </tbody>
</table>
