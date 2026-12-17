{{-- jwt-decoder page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>解码 JSON Web Token</h2>
<p>JWT 由三段 Base64URL 编码的内容组成，以点号分隔：头部、包含声明的载荷，以及签名。粘贴令牌，即可以格式化的 JSON 查看其头部和载荷，并确认它何时过期。</p>

<h2>这款 JWT 解码器能做什么？</h2>
<ul>
    <li>以格式化的 JSON 查看头部（算法和令牌类型）及载荷。</li>
    <li>将签发时间、生效时间和过期时间显示为易读的日期，并清楚标明“已过期”或“仍有效”。</li>
    <li>可直接粘贴整个 <code>Authorization</code> 请求头：<code>Bearer</code> 前缀会自动去除。</li>
</ul>

<h2>如何解码 JWT</h2>
<ol>
    <li>将令牌粘贴到输入窗格中，或点击“示例”。</li>
    <li>在输出窗格中查看头部、载荷和时间声明。</li>
</ol>

<h2>常见的 JWT 声明</h2>
<table>
    <thead><tr><th>声明</th><th>含义</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>主题（Subject）：令牌所指的对象，通常是用户 ID</td></tr>
        <tr><td><code>iss</code></td><td>签发者（Issuer）：创建令牌的一方</td></tr>
        <tr><td><code>aud</code></td><td>受众（Audience）：令牌的目标接收方</td></tr>
        <tr><td><code>iat</code></td><td>签发时间（Issued at）：令牌的创建时间</td></tr>
        <tr><td><code>nbf</code></td><td>生效时间（Not before）：在此时间之前令牌无效</td></tr>
        <tr><td><code>exp</code></td><td>过期时间（Expires at）：在此时间之后令牌无效</td></tr>
    </tbody>
</table>
