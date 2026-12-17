{{-- time-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>換算時間單位</h2>
<p>1.5 小時有幾分鐘？一年有幾秒？從奈秒到世紀，任何時間長度都能換算。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>月與年採用平均公曆年（365.2425 天）計算。</li>
    <li>一次換算多個數值，每行一個。</li>
    <li>在數字後面加上單位，例如 <code>3 d</code>，即可讓該行以此單位換算。</li>
    <li>選擇<em>所有單位</em>，即可看到某個數值在每種單位下的結果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>選擇要換算的來源單位與目標單位。</li>
    <li>每行輸入一個數值。</li>
    <li>複製結果，或使用交換功能反向換算。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
