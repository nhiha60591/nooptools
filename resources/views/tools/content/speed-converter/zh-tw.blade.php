{{-- speed-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>換算速度單位</h2>
<p>將速限從公里/小時換成英里/小時，把風速從節換成公尺/秒，或換算訓練用的配速。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>支援公尺/秒、公里/小時、英里/小時、節、英尺/秒與馬赫。</li>
    <li>可一次換算多個數值，每行一個。</li>
    <li>在數字後面加上單位，例如 <code>20 kn</code>，即可讓該行以該單位進行換算。</li>
    <li>選擇<em>所有單位</em>，即可看到某個數值在每種單位下的結果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>選擇要換算的來源單位和目標單位。</li>
    <li>每行輸入一個數值。</li>
    <li>複製結果，或使用「互換」按鈕反向換算。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
