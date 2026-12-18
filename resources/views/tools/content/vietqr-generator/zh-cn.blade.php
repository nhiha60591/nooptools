{{-- vietqr-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用二维码收取银行转账</h2>
<p>VietQR 是越南的国家银行转账二维码标准，由 NAPAS 运营。付款人在银行 App 中扫描你的二维码后，银行、账号和户名会自动填好，确认即可完成转账。不会输错账号，二维码本身也不收取任何费用。</p>
<p>本工具直接在浏览器中生成 VietQR 二维码。你的账号和金额不会发送到我们的服务器，生成的二维码也不会过期。</p>

<h2>使用方法</h2>
<ol>
    <li>选择你的<strong>银行</strong>，并输入<strong>账号</strong>。</li>
    <li>选择<strong>类型</strong>：<strong>静态</strong>由付款人自行输入金额，<strong>动态</strong>则在二维码中包含金额。</li>
    <li>如果是动态二维码，请输入<strong>金额（VND）</strong>。你也可以添加<strong>转账备注</strong>，例如订单号。</li>
    <li>选择<strong>圆点</strong>和<strong>边角</strong>样式、<strong>颜色</strong>以及图片<strong>格式</strong>。</li>
    <li>点击<strong>下载</strong>，然后用你自己的银行 App 扫描二维码，核对信息无误后再分享出去。</li>
</ol>

<h2>静态还是动态？</h2>
<table>
    <thead>
        <tr><th></th><th>静态</th><th>动态</th></tr>
    </thead>
    <tbody>
        <tr><td>包含内容</td><td>银行和账号</td><td>银行、账号和金额</td></tr>
        <tr><td>金额</td><td>由付款人输入</td><td>自动为付款人填好</td></tr>
        <tr><td>适用场景</td><td>店铺柜台的收款牌、摊位或小费罐</td><td>发票、网上订单、房租和分摊账单</td></tr>
        <tr><td>重复使用</td><td>打印一次，每笔付款都能用</td><td>每个金额都要生成新的二维码</td></tr>
    </tbody>
</table>
<p>两种类型都可以添加转账备注。建议在备注中填写订单号或发票号，方便你在银行对账单中核对每一笔付款。</p>

<h2>VietQR 二维码里有什么</h2>
<p>二维码中保存的是全球银行通用的 EMVCo 格式文本，包含以下字段：</p>
<ul>
    <li>VietQR 方案标识，以及银行的 6 位银行识别码（BIN），例如 Vietcombank 的 <code>970436</code>。</li>
    <li>你的账号，以及表示向账户转账的服务代码。</li>
    <li>币种（越南盾）和国家（越南）。</li>
    <li>动态二维码还包含金额；如果添加了转账备注，也会包含备注。</li>
    <li>校验码，银行 App 可据此判断二维码是否损坏或被篡改。</li>
</ul>

<h2>小提示</h2>
<ul>
    <li>新生成的二维码，请务必先用自己的银行 App 扫描，并核对显示的户名。</li>
    <li>请使用银行 App 中的账号，而不是银行卡号。</li>
    <li>转账备注请尽量简短，且不要带重音符号。重音符号会被自动去除。</li>
    <li>打印静态二维码放在柜台时，宽度至少 3 cm，并保持平整、干净。</li>
</ul>
