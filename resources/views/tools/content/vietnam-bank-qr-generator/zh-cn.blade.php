{{-- vietnam-bank-qr-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用二维码收取银行转账</h2>
<p>VietQR 是越南由 NAPAS 运营的全国性银行转账二维码标准。付款人在银行 App 中扫描您的二维码,就能看到已自动填好的银行、账号和户名,确认后即可完成转账。不会输错信息,二维码本身也不收取任何费用。</p>
<p>本工具直接在浏览器中生成 VietQR 二维码。您的账号和金额不会发送到我们的服务器,生成的二维码也不会过期。</p>

<h2>使用方法</h2>
<ol>
    <li>选择您的<strong>银行</strong>,并输入<strong>账号</strong>。</li>
    <li>选择<strong>类型</strong>:选<strong>静态</strong>由付款人输入金额,选<strong>动态</strong>则在二维码中包含金额。</li>
    <li>如果是动态二维码,请输入<strong>金额(VND)</strong>。</li>
    <li>也可以添加<strong>交易 ID</strong>(例如订单号或发票号)和<strong>转账备注</strong>。</li>
    <li>选择<strong>圆点</strong>和<strong>边角</strong>样式、<strong>颜色</strong>以及图片<strong>格式</strong>。</li>
    <li>点击<strong>下载</strong>,然后用您自己的银行 App 扫描二维码,核对信息无误后再分享。</li>
</ol>

<h2>静态还是动态?</h2>
<table>
    <thead>
        <tr><th></th><th>静态</th><th>动态</th></tr>
    </thead>
    <tbody>
        <tr><td>包含内容</td><td>银行和账号</td><td>银行、账号和金额</td></tr>
        <tr><td>金额</td><td>由付款人输入</td><td>自动为付款人填好</td></tr>
        <tr><td>适用场景</td><td>店铺柜台的收款牌、摊位或小费罐</td><td>发票、网上订单、房租和合租账单</td></tr>
        <tr><td>重复使用</td><td>打印一次,每笔付款都能用</td><td>每个金额都要生成新的二维码</td></tr>
    </tbody>
</table>
<p>两种类型都可以包含交易 ID 和转账备注。交易 ID 会添加到备注的开头,因此会显示在您的银行流水中,方便您把每笔付款与对应订单匹配。</p>

<h2>VietQR 二维码里有什么</h2>
<p>二维码中保存的是全球银行通用的 EMVCo 格式文本,包含以下字段:</p>
<ul>
    <li>VietQR 方案标识,以及银行的 6 位银行识别码(BIN),例如 Vietcombank 的 <code>970436</code>。</li>
    <li>您的账号,以及表示转账到账户的服务代码。</li>
    <li>币种(越南盾)和国家(越南)。</li>
    <li>如果是动态二维码,还有金额。</li>
    <li>如果您添加了交易 ID 和转账备注,交易 ID 位于参考字段中,备注则单独存放。</li>
    <li>校验码,银行 App 可以据此判断二维码是否损坏或被篡改。</li>
</ul>

<h2>小提示</h2>
<ul>
    <li>新生成的二维码请务必先用自己的银行 App 扫描,并核对显示的户名。</li>
    <li>请使用银行 App 中的账号,而不是银行卡号。</li>
    <li>转账备注请尽量简短,且不要带声调符号。声调符号会被自动去除。</li>
    <li>打印静态二维码放在柜台时,宽度至少 3 厘米,并保持平整、干净。</li>
</ul>
