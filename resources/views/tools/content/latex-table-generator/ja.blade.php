{{-- latex-table-generator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>スプレッドシートからLaTeXの表を作成</h2>
<p>LaTeXのtabularを手で書くと、& を数えたり記号をエスケープしたりと手間がかかります。Excel、Googleスプレッドシート、CSVの結果を貼り付ければ、論文にそのまま使える表になります。</p>

<h2>できること</h2>
<ul>
    <li><code>table</code> と <code>tabular</code> 環境を丸ごと作成します。</li>
    <li><code>&amp;</code>、<code>%</code>、<code>$</code>、<code>#</code>、<code>_</code> などの特殊文字をエスケープします。</li>
    <li>見出し行を太字にして罫線を付けるか、シンプルにできます。</li>
    <li>列を左・中央・右揃えにできます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>スプレッドシートのセルをコピーして入力欄に貼り付けます。</li>
    <li>配置、見出し、罫線を選びます。</li>
    <li>LaTeXを文書にコピーし、キャプションを編集します。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
