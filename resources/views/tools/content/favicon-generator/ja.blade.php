{{-- favicon-generator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>1枚の画像からサイト用アイコンをまとめて作成</h2>
<p>ファビコンは、ブラウザのタブやブックマークに表示される小さなアイコンです。スマートフォンや検索結果では、さらに大きいサイズのアイコンが使われます。このツールなら、必要なアイコンをすべて一度に作成できます。</p>

<h2>サイトにファビコンを設定する方法</h2>
<ol>
    <li>入力欄に画像をドロップするか、入力欄をクリックしてファイルを選択します。</li>
    <li>サイト名を入力します。透過にしたくない場合は、背景色を選びます。</li>
    <li>「ダウンロード」をクリックし、ダウンロードしたファイルを解凍します。</li>
    <li>アイコンをWebサイトのルートフォルダにアップロードします。</li>
    <li>HTMLコードを、すべてのページの <code>&lt;head&gt;</code> 内に貼り付けます。</li>
</ol>

<h2>各ファイルの用途</h2>
<table>
    <thead>
        <tr><th>ファイル</th><th>用途</th></tr>
    </thead>
    <tbody>
        <tr><td><code>favicon.ico</code></td><td>ブラウザのタブ、ブックマーク、古いブラウザ</td></tr>
        <tr><td><code>favicon-16x16.png</code>, <code>favicon-32x32.png</code></td><td>ブラウザのタブ</td></tr>
        <tr><td><code>apple-touch-icon.png</code></td><td>iPhoneやiPadのホーム画面</td></tr>
        <tr><td><code>icon-192.png</code>, <code>icon-512.png</code></td><td>Androidのホーム画面</td></tr>
        <tr><td><code>site.webmanifest</code></td><td>Androidで使うアイコンを指定するファイル</td></tr>
    </tbody>
</table>

<h2>背景は透過にするべき？</h2>
<p>透過アイコンは、ブラウザのタブできれいに表示されます。iPhoneでは透過部分が黒くなるため、気になる場合は背景色を選んでください。</p>
