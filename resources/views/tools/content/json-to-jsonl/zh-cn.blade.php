{{-- json-to-jsonl page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON 与 JSON Lines 互相转换</h2>
<p>从 BigQuery、Elasticsearch 到 OpenAI 微调，很多工具都要求每行一条 JSON 记录。你可以把 JSON 数组转换为 JSONL，也可以把 JSONL 转回易读的数组。</p>

<h2>它能做什么？</h2>
<ul>
    <li>将 JSON 数组转换为 JSONL，每行一个紧凑的对象。</li>
    <li>将 JSONL 转回格式化的 JSON 数组。</li>
    <li>在 JSONL 文件中准确定位 JSON 无效的行。</li>
    <li>将结果下载为 <code>.jsonl</code> 或 <code>.json</code> 文件。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 JSON 数组或 JSONL 粘贴到输入框中。</li>
    <li>选择转换方向，或点击“交换”。</li>
    <li>复制或下载结果。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
