{{-- paypal-fee-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>雙向計算 PayPal 手續費</h2>
<p>查看 PayPal 從一筆付款中收取多少費用,或計算要請款多少,才能在扣除手續費後收到全額。</p>

<h2>使用方式</h2>
<ol>
    <li>在<strong>設定</strong>中選擇<strong>模式</strong>:「依金額計算手續費」或「計算要求的金額」。</li>
    <li>輸入<strong>付款金額</strong>,或<strong>您想收到的金額</strong>。</li>
    <li>選擇<strong>付款類型</strong>,若付款來自其他國家,請開啟<strong>國際付款</strong>。</li>
    <li>查看手續費,以及您實收的金額或應要求的金額。</li>
</ol>

<h2>PayPal 手續費一覽(美國)</h2>
<table>
    <thead>
        <tr><th>付款類型</th><th>手續費</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal 結帳</td><td>3.49% + 0.49</td></tr>
        <tr><td>信用卡付款</td><td>2.99% + 0.49</td></tr>
        <tr><td>商品與服務</td><td>2.99%</td></tr>
        <tr><td>國際付款</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>不含貨幣轉換手續費。</p>

<h2>計算範例</h2>
<p>客戶透過 PayPal 結帳支付 100.00。PayPal 收取 3.98,因此您的帳戶會收到 96.02。若要收到完整的 100.00,請改為要求 104.12。</p>
<x-calculator-example :tool="$tool" />
