{{-- speed-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>速度の単位を変換</h2>
<p>制限速度をkm/hからmphに、風速をノットからm/sに変換したり、ランニングのペースを計算したりできます。</p>

<h2>できること</h2>
<ul>
    <li>m/s、km/h、mph、ノット、ft/s、マッハに対応します。</li>
    <li>1行に1つずつ、複数の値をまとめて変換できます。</li>
    <li><code>20 kn</code> のように数値の後に単位を書くと、その行はその単位から変換されます。</li>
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
