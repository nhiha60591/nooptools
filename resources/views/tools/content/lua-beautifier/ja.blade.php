{{-- lua-beautifier page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Luaコードを整形</h2>
<p>ゲーム、Neovimの設定、Roblox、組み込みシステム向けのLuaスクリプトを整えます。整形にはブラウザーで動くようにコンパイルしたStyLuaを使うので、コマンドライン版と同じ結果が得られます。</p>

<h2>できること</h2>
<ul>
    <li>スペース2つ・4つ・タブでインデントし直します。</li>
    <li>文字列の引用符をダブルかシングルに揃えます。</li>
    <li>Lua 5.1〜5.4とLuau（Roblox）を整形できます。</li>
    <li>構文エラーを行と列で表示します。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にLuaを貼り付けるか、<code>.lua</code> ファイルを開きます。</li>
    <li>インデントと引用符のスタイルを選びます。</li>
    <li>整形済みのコードをコピーまたはダウンロードします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
