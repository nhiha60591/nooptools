{{-- data-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 JSON、YAML、XML 和 CSV 之间转换</h2>
<p>无需编写脚本，即可在不同格式之间迁移数据。把 JSON API 响应转换成 YAML 配置文件，把 CSV 导出文件转换成应用可用的 JSON，或把 XML 订阅源转换成便于处理的 JSON。</p>

<h2>这个转换器能做什么？</h2>
<ul>
    <li>在 JSON、YAML、XML 和 CSV 之间任意互相转换。</li>
    <li>点击“交换”，即可把输出变为输入，并反转转换方向。</li>
    <li>CSV 和 XML 中的数字和 true/false 值，在 JSON 和 YAML 中会转换为真正的数字和布尔值。</li>
    <li>CSV 文件格式有误时，会显示带行号的清晰错误提示。</li>
    <li>下载结果时自动使用正确的扩展名。</li>
</ul>

<h2>如何转换数据</h2>
<ol>
    <li>将数据粘贴到“输入”窗格，或点击“打开文件”。</li>
    <li>选择源格式和目标格式。</li>
    <li>复制或下载结果。</li>
</ol>

<h2>应该选择哪种格式？</h2>
<table>
    <thead><tr><th>格式</th><th>适用场景</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API 和 Web 应用</td></tr>
        <tr><td>YAML</td><td>需要人工编辑的配置文件，例如 Docker Compose、Kubernetes 和 CI 流水线</td></tr>
        <tr><td>XML</td><td>较旧的 API、订阅源以及带属性的文档</td></tr>
        <tr><td>CSV</td><td>用于 Excel、Google Sheets 等电子表格的表格数据</td></tr>
    </tbody>
</table>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
