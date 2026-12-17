{{-- temperature-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>換算溫度</h2>
<p>查詢其他國家的天氣、依照國外食譜設定烤箱溫度，或是在理化課上使用克爾文。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>支援攝氏、華氏、克爾文與蘭金，包括負數。</li>
    <li>一次換算多個數值，每行輸入一個。</li>
    <li>在數字後面加上單位，例如 <code>300 K</code>，即可從該單位換算這一行。</li>
    <li>選擇<em>所有單位</em>，即可看到同一個數值在每種單位下的結果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>選擇要換算的來源單位與目標單位。</li>
    <li>每行輸入一個數值。</li>
    <li>複製結果，或使用「交換」按鈕反向換算。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
