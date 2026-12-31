{{-- text-diff page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>找出两段文本之间的差异</h2>
<p>对比合同、文章、列表或代码的两个版本。新增和删除的行会用颜色标出，具体修改过的字词也会突出显示。</p>

<h2>如何对比两段文本</h2>
<ol>
    <li>将第一个版本粘贴到<strong>原始文本</strong>中。</li>
    <li>将第二个版本粘贴到<strong>修改后的文本</strong>中。</li>
    <li>开启<strong>忽略大小写</strong>或<strong>忽略空格</strong>，即可隐藏细微的差异。</li>
    <li>查看对比结果，也可以将其下载为 .diff 文件。</li>
</ol>

<h2>如何阅读对比结果</h2>
<table>
    <thead>
        <tr><th>标记</th><th>含义</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>该行只存在于原始文本中</td></tr>
        <tr><td><code>+</code></td><td>该行只存在于修改后的文本中</td></tr>
        <tr><td>无标记</td><td>该行在两段文本中都有</td></tr>
    </tbody>
</table>
<p>被修改过的行会出现两次：一次显示为删除，一次显示为新增。左侧的数字是该行在各段文本中的行号。</p>
