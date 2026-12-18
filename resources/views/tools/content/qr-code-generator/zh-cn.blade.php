{{-- qr-code-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用任意文本生成二维码</h2>
<p>二维码是一种手机摄像头可以识别的方形条码。扫描后可以打开网站、连接 Wi-Fi、保存联系人或显示一段文字。输入或粘贴内容,二维码会立即生成,随时可以下载。</p>
<p>这里生成的是静态码:内容直接存储在图案本身中。它们永不过期,没有扫描次数限制,也不会让用户经过跟踪链接跳转。所有内容都在浏览器中生成,您输入的任何内容都不会发送到我们的服务器。</p>

<h2>使用方法</h2>
<ol>
    <li>在左侧粘贴链接或输入文本。如需生成 Wi-Fi、联系人等二维码,请使用下方的格式之一。</li>
    <li>印刷和设计工具建议选择 <strong>SVG</strong>,文档、聊天和网站建议选择 <strong>PNG</strong>。</li>
    <li>设置<strong>尺寸 (px)</strong>和二维码周围的<strong>边距</strong>。</li>
    <li>设计样式:选择<strong>点</strong>、<strong>定位角</strong>和<strong>定位角圆点</strong>的形状,设置<strong>颜色</strong>和<strong>背景</strong>,还可以按需添加您的 <strong>Logo</strong>。</li>
    <li>点击<strong>下载</strong>保存图片,或点击<strong>复制</strong>复制 SVG 代码或 PNG 数据 URL。</li>
    <li>打印或分享之前,请先用手机扫一扫确认。</li>
</ol>

<h2>二维码可以包含哪些内容</h2>
<p>手机能够识别这些格式,并提供相应的操作,例如连接网络或拨打电话。</p>
<table>
    <thead>
        <tr><th>类型</th><th>需要输入的文本</th></tr>
    </thead>
    <tbody>
        <tr><td>网站</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi 网络</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>电子邮件</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>拨打电话</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>短信</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>位置</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>名片</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>纯文本</td><td>任意文本,支持任何语言</td></tr>
    </tbody>
</table>
<p>对于 Wi-Fi,WPA 和 WPA2 网络请使用 <code>T:WPA</code>,较旧的网络使用 <code>T:WEP</code>,开放网络使用 <code>T:nopass</code>。网络名称或密码中的 <code>;</code>、<code>,</code>、<code>:</code> 或 <code>\</code> 前面需要加一个反斜杠。</p>

<h2>设计二维码样式</h2>
<table>
    <thead>
        <tr><th>选项</th><th>可选项</th></tr>
    </thead>
    <tbody>
        <tr><td>点</td><td>方形、圆角(相邻的点连接成平滑的形状)或圆点(圆形的点)</td></tr>
        <tr><td>定位角</td><td>方形、圆角或圆形,用于四角中的三个大方块</td></tr>
        <tr><td>定位角圆点</td><td>方形、圆角或圆形,用于每个定位角方块内部的点</td></tr>
        <tr><td>透明背景</td><td>背景留空,方便您把二维码放到自己的设计上</td></tr>
        <tr><td>Logo</td><td>来自您设备的图片,放置在中间的小衬底上;<strong>Logo 大小 (%)</strong>用于设置宽度</td></tr>
    </tbody>
</table>
<p>添加 Logo 后,二维码始终使用高纠错级别,因此即使 Logo 遮住了一部分,仍然可以被识别。您的 Logo 只在浏览器中读取,不会被上传。</p>

<h2>纠错级别</h2>
<p>二维码会存储额外的恢复数据,因此即使部分图案损坏或被遮挡,仍然可以读取。级别越高越可靠,但二维码也会越密集。</p>
<table>
    <thead>
        <tr><th>级别</th><th>可恢复比例</th><th>适用场景</th></tr>
    </thead>
    <tbody>
        <tr><td>低</td><td>约 7%</td><td>在屏幕上显示的长文本</td></tr>
        <tr><td>中</td><td>约 15%</td><td>大多数用途</td></tr>
        <tr><td>较高</td><td>约 25%</td><td>可能磨损的印刷二维码</td></tr>
        <tr><td>高</td><td>约 30%</td><td>小尺寸印刷、粗糙表面,或叠加 Logo</td></tr>
    </tbody>
</table>

<h2>让二维码每次都能扫出的小技巧</h2>
<ul>
    <li>保持强烈的对比度:浅色背景上使用深色二维码。反色或颜色过浅的二维码在很多手机上无法识别。</li>
    <li>使用透明背景时,请把二维码放在浅色、单一的区域,不要放在照片或深色背景上。</li>
    <li>二维码周围至少留出 4 个模块的边距。扫描器需要这片空白区域来定位二维码。</li>
    <li>打印宽度至少 2 cm(0.8 in),如果需要远距离扫描,请适当放大。</li>
    <li>内容越短,二维码越简单。请使用短链接,而不是带有跟踪参数的长网址。</li>
    <li>大尺寸打印时请使用 SVG,边缘才能保持清晰。</li>
</ul>
