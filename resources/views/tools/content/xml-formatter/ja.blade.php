{{-- xml-formatter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XMLの整形と検証</h2>
<p>1行に詰まったXMLを、きれいにインデントされたツリーに変換します。APIレスポンス、SOAPメッセージ、サイトマップ、RSSフィード、Androidのレイアウト、Mavenのファイルなどに使えます。</p>

<h2>このXML整形ツールでできること</h2>
<ul>
    <li>入れ子の要素をスペース2つ、スペース4つ、タブでインデントできます。</li>
    <li><code>&lt;name&gt;Ada&lt;/name&gt;</code>のような短い要素は1行のまま保ちます。</li>
    <li>コメント、CDATAセクション、XML宣言はそのまま残します。</li>
    <li>XMLが整形式かどうかを検証し、エラーの行と列を表示します。</li>
    <li>結果を<code>.xml</code>ファイルとしてダウンロードできます。</li>
</ul>

<h2>XMLを整形する方法</h2>
<ol>
    <li>入力欄にXMLを貼り付けるか、「ファイルを開く」をクリックします。</li>
    <li>インデントを選びます。</li>
    <li>整形されたXMLをコピーするか、ダウンロードします。</li>
</ol>

<h2>整形式のXMLとは</h2>
<p>整形式のXMLには、ルート要素がちょうど1つあり、すべてのタグが閉じられ、タグが交差せずに入れ子になり、属性値が引用符で囲まれています。テキスト内の<code>&lt;</code>と<code>&amp;</code>は、<code>&amp;lt;</code>と<code>&amp;amp;</code>と書く必要があります。</p>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
