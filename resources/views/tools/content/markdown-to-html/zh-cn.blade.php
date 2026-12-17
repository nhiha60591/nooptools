{{-- markdown-to-html page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown 转 HTML</h2>
<p>用 Markdown 写作，生成干净的 HTML，可直接粘贴到 CMS、邮件模板或网页中。实时预览让你边输入边查看最终效果。</p>

<h2>这个转换器能做什么？</h2>
<ul>
    <li>转换 GitHub 风格的 Markdown：标题、列表、链接、图片、表格、任务列表和围栏代码块。</li>
    <li>在编辑器下方实时预览渲染后的 HTML。</li>
    <li>打开 <code>.md</code> 文件，并将结果下载为 <code>.html</code> 文件。</li>
</ul>

<h2>如何将 Markdown 转换为 HTML</h2>
<ol>
    <li>在“输入”窗格中输入或粘贴 Markdown，或点击“打开文件”。</li>
    <li>在“预览”中检查结果。</li>
    <li>复制或下载 HTML。</li>
</ol>

<h2>Markdown 速查表</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>需要反向转换？请使用 <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML 转 Markdown 转换器</a>。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
