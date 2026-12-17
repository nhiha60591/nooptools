{{-- data-storage-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>データ容量を変換</h2>
<p>1 TBのドライブが931 GBと表示される理由、1ギガバイトが何メガバイトか、ファイルが何ビットかを調べられます。</p>

<h2>できること</h2>
<ul>
    <li>10進単位（kB、MB、GB、TB、PB）と2進単位（KiB、MiB、GiB、TiB、PiB）に対応します。</li>
    <li>1行に1つずつ、複数の値をまとめて変換できます。</li>
    <li><code>1 TB</code> のように数値の後に単位を書くと、その行はその単位から変換されます。</li>
    <li>「すべての単位」を選ぶと、すべての単位での値を表示します。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>変換元と変換先の単位を選びます。</li>
    <li>値を1行に1つずつ入力します。</li>
    <li>結果をコピーするか、「入れ替え」で逆方向に変換します。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
