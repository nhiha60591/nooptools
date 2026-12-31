{{-- remove-duplicate-lines page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>どんなリストも数秒で整理</h2>
<p>メールアドレス、キーワード、名前、ログの行などを貼り付けるだけで、同じ行は1つだけ残ります。順序は変わりません。</p>

<h2>例</h2>
<x-tool-example :tool="$tool" />

<h2>どのオプションを使えばいい？</h2>
<ul>
    <li><strong>大文字と小文字を区別しない</strong>を選ぶと、Anna と ANNA を同じ行として扱います。</li>
    <li><strong>行の空白を除去</strong>を選ぶと、行頭と行末のスペースを取り除きます。コピーしたリストでは、このスペースが重複を見えにくくしていることがよくあります。</li>
    <li><strong>空行を削除</strong>を選ぶと、空白の行も削除します。選ばない場合、空行はそのまま残ります。</li>
</ul>
