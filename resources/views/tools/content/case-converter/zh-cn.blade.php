{{-- case-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在不同命名格式之间转换文本</h2>
<p>几秒钟即可重命名变量、列名和键名。每行粘贴一个名称，即可将它们全部转换为 camelCase、snake_case、kebab-case 或其他格式。即使是 <code>getUserByID</code> 或 <code>HTTP response</code> 这样的混合输入，转换器也能正确拆分单词。</p>

<h2>这个大小写转换器能做什么？</h2>
<ul>
    <li>转换为 camelCase、PascalCase、snake_case、kebab-case、CONSTANT_CASE、Title Case、Sentence case、全小写或全大写。</li>
    <li>一次转换整个列表：每一行单独转换。</li>
    <li>支持任何语言，包括带重音符号的字母。</li>
</ul>

<h2>如何转换大小写</h2>
<ol>
    <li>将文本粘贴到“输入”窗格中，每行一个名称。</li>
    <li>选择目标格式。</li>
    <li>复制结果。</li>
</ol>

<h2>命名格式一览</h2>
<table>
    <thead><tr><th>格式</th><th>示例</th><th>常见用途</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript 和 Java 变量</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>类名和组件名</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python、Ruby 和数据库列名</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL、CSS 类名和文件名</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>常量和环境变量</td></tr>
    </tbody>
</table>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
