{{-- weight-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>換算重量單位</h2>
<p>將體重從公斤換算為磅或英石，把食譜的盎司換算為公克，或是確認運費計算用的重量。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>支援公克、公斤、公噸、盎司、磅、英石、美制與英制噸，以及克拉。</li>
    <li>可一次換算多個數值，每行輸入一個。</li>
    <li>在數字後面加上單位，例如 <code>12 st</code>，即可只換算該行的數值。</li>
    <li>選擇<em>所有單位</em>，即可同時查看該數值在每種單位下的結果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>選擇要換算的來源單位與目標單位。</li>
    <li>每行輸入一個數值。</li>
    <li>複製結果，或使用互換功能反向換算。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
