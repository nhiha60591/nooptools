{{-- uuid-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>生成 UUID 和 ULID</h2>
<p>为数据库记录、API 资源、文件和测试数据创建唯一 ID。一次最多可生成 500 个，并以列表形式复制，每行一个。</p>

<h2>这个生成器能做什么？</h2>
<ul>
    <li>生成随机 UUID v4、按时间排序的 UUID v7 或 ULID。</li>
    <li>一次生成 1 到 500 个 ID，可选小写或大写。</li>
    <li>ID 由浏览器的安全随机数生成器生成。</li>
</ul>

<h2>如何生成 UUID</h2>
<ol>
    <li>选择类型和所需数量。</li>
    <li>点击“生成”获取一批新的 ID。</li>
    <li>复制列表，或下载为文本文件。</li>
</ol>

<h2>UUID v4、UUID v7 还是 ULID？</h2>
<table>
    <thead><tr><th>类型</th><th>示例</th><th>适用场景</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>不关心顺序的一般用途</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>数据库主键：新 ID 排在旧 ID 之后，有助于保持索引高效</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>简短、可排序，易于阅读，也方便在 URL 中使用</td></tr>
    </tbody>
</table>
