{{-- json-to-jsonl page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 JSON 與 JSON Lines 之間轉換</h2>
<p>許多工具，從 BigQuery、Elasticsearch 到 OpenAI 微調，都要求每行一筆 JSON 紀錄。將 JSON 陣列轉為 JSONL，或將 JSONL 轉回易讀的陣列。</p>

<h2>你可以用它做什麼？</h2>
<ul>
    <li>將 JSON 陣列轉為 JSONL，每行一個精簡的物件。</li>
    <li>將 JSONL 轉回格式化排版的 JSON 陣列。</li>
    <li>在 JSONL 檔案中找出含有無效 JSON 的確切行數。</li>
    <li>將結果下載為 <code>.jsonl</code> 或 <code>.json</code>。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>將 JSON 陣列或 JSONL 貼入「輸入」面板。</li>
    <li>選擇轉換方向，或按下「交換」。</li>
    <li>複製或下載結果。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
