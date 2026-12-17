{{-- number-base-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在十六進位、十進位、二進位與八進位之間轉換</h2>
<p>在任何進位中輸入數字，即可同時看到四種進位的結果。適用於色碼、位元旗標、記憶體位址和檔案權限等情境。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>一次完成十六進位轉十進位、十進位轉十六進位、二進位轉十進位等各種轉換。</li>
    <li>可使用 <code>0x</code>、<code>0b</code> 和 <code>0o</code> 等前綴，或自行選擇輸入的進位制。</li>
    <li>一行一個數字，可一次轉換多個數字。</li>
    <li>可處理非常大的數字和負數，且不會遺失任何位數。</li>
    <li>二進位以每四個位元為一組顯示，方便閱讀。</li>
</ul>

<h2>如何轉換數字</h2>
<ol>
    <li>在「輸入」窗格中輸入或貼上數字，一行一個。</li>
    <li>將「來源」保持為「自動偵測」，或選擇你輸入的進位制。</li>
    <li>複製你需要的進位制結果。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
