{{-- favicon-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>一张图片生成网站所需的全部图标</h2>
<p>Favicon 是显示在浏览器标签页和书签中的小图标。手机和搜索结果会使用尺寸更大的版本。这个工具可以一次性生成所有尺寸。</p>

<h2>如何为网站添加 favicon</h2>
<ol>
    <li>将图片拖到“输入”区域,或点击该区域选择文件。</li>
    <li>输入网站名称;如果不想要透明背景,请选择一种背景颜色。</li>
    <li>点击“下载”并解压文件。</li>
    <li>将图标上传到网站的根目录。</li>
    <li>把 HTML 代码粘贴到每个页面的 <code>&lt;head&gt;</code> 内。</li>
</ol>

<h2>各文件的用途</h2>
<table>
    <thead>
        <tr><th>文件</th><th>使用场景</th></tr>
    </thead>
    <tbody>
        <tr><td><code>favicon.ico</code></td><td>浏览器标签页、书签和旧版浏览器</td></tr>
        <tr><td><code>favicon-16x16.png</code>, <code>favicon-32x32.png</code></td><td>浏览器标签页</td></tr>
        <tr><td><code>apple-touch-icon.png</code></td><td>iPhone 和 iPad 的主屏幕</td></tr>
        <tr><td><code>icon-192.png</code>, <code>icon-512.png</code></td><td>Android 的主屏幕</td></tr>
        <tr><td><code>site.webmanifest</code></td><td>告诉 Android 使用哪些图标</td></tr>
    </tbody>
</table>

<h2>要不要透明背景?</h2>
<p>透明图标在浏览器标签页中效果很好。但在 iPhone 上,透明区域会变成黑色,如果你在意这一点,请选择一种背景颜色。</p>
