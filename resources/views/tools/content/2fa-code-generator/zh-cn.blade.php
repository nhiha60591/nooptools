{{-- 2fa-code-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>通过密钥获取 2FA 验证码</h2>
<p>双重验证（2FA）需要输入一个每 30 秒变化一次的 6 位验证码。身份验证器应用通过密钥生成这个验证码，本工具也一样。粘贴密钥，即可看到当前验证码，并显示距离下一个验证码的倒计时。</p>
<p>所有操作都在浏览器中完成。您的密钥不会发送到我们的服务器，也不会被保存。</p>

<h2>使用方法</h2>
<ol>
    <li>从您正在设置的网站或备份中复制 2FA 密钥。</li>
    <li>将其粘贴到左侧。您也可以粘贴 <code>otpauth://</code> 链接，或粘贴多个密钥，每行一个。</li>
    <li>请在倒计时结束前复制验证码。新的验证码会自动出现。</li>
    <li>只有在网站要求使用非标准设置时，才需要修改<strong>位数</strong>、<strong>周期（秒）</strong>或<strong>算法</strong>。</li>
</ol>

<h2>可以粘贴的内容</h2>
<table>
    <thead>
        <tr><th>输入内容</th><th>示例</th></tr>
    </thead>
    <tbody>
        <tr><td>密钥</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>带空格的密钥</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>二维码中的 otpauth:// 链接</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p><code>otpauth://</code> 链接中包含的设置（如位数或周期）优先于选项中的设置。</p>

<h2>2FA 验证码的工作原理</h2>
<p>验证码遵循 TOTP 标准（RFC 6238），Google Authenticator、Microsoft Authenticator、Authy 以及大多数网站都在使用。</p>
<ol>
    <li>密钥从 Base32 解码为字节，这些字节由您和网站共同持有。</li>
    <li>当前时间按 30 秒划分为一个个时间步，因此所有人得到的步数相同。</li>
    <li>以密钥为键，对步数计算 HMAC-SHA1，再截取为一个 6 位数字。</li>
    <li>网站会进行同样的计算。如果两个数字一致，您就能登录。</li>
</ol>
<p>由于只需要时间和密钥，验证码在离线状态下也能使用。不过，您设备上的时钟必须准确。</p>

<h2>妥善保管您的密钥</h2>
<ul>
    <li>2FA 密钥和密码一样敏感。任何拿到它的人都可以生成您的验证码。</li>
    <li>请将备份存放在密码管理器或加密笔记中，切勿以明文通过电子邮件或聊天工具发送。</li>
    <li>只在像本工具这样在浏览器中运行的工具里粘贴密钥。</li>
</ul>
