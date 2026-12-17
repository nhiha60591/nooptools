{{-- data-storage-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>換算資料容量</h2>
<p>查明為什麼 1 TB 的硬碟會顯示為 931 GB、1 GB 等於多少 MB，或是一個檔案有多少位元。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>支援十進位單位（kB、MB、GB、TB、PB）和二進位單位（KiB、MiB、GiB、TiB、PiB）。</li>
    <li>一次換算多個數值，每行一個。</li>
    <li>在數字後面加上單位，例如 <code>1 TB</code>，即可用該單位換算這一行。</li>
    <li>選擇<em>所有單位</em>，即可看到某個數值在每種單位下的結果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>選擇要換算的來源單位和目標單位。</li>
    <li>每行輸入一個數值。</li>
    <li>複製結果，或使用交換功能反向換算。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
