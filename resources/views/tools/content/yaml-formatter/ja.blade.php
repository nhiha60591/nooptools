{{-- yaml-formatter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>信頼できる YAML の整形</h2>
<p>YAML はインデントで構造が決まるため、スペースが 1 つ間違うだけで設定ファイルが動かなくなることがあります。このツールはファイルをチェックし、値を一切変更せずに、そろったインデントで書き出します。</p>

<h2>YAML の整形方法</h2>
<ol>
    <li>YAML を貼り付けるか、ファイルを開きます。</li>
    <li>スペース 2 つか 4 つを選びます。</li>
    <li>キーをアルファベット順に並べたい場合は、<strong>キーを並べ替え</strong>をオンにします。</li>
    <li>結果をコピーまたはダウンロードします。ファイルにエラーがある場合は、その行と列が表示されます。</li>
</ol>

<h2>例</h2>
<x-tool-example :tool="$tool" />

<h2>YAML でよくある間違い</h2>
<ul>
    <li>スペースの代わりにタブを使っている</li>
    <li><code>name:Demo</code> のように、コロンの後ろのスペースが抜けている</li>
    <li><code>1.10</code> のようなバージョン番号を引用符なしで書き、多くのプログラムで数値の 1.1 として読み込まれてしまう</li>
</ul>
