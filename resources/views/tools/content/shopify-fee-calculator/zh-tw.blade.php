{{-- shopify-fee-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在訂價前先了解你的 Shopify 手續費</h2>
<p>每筆 Shopify 訂單都需要支付付款手續費，費用依你的方案與付款服務供應商而定。輸入一筆訂單，就能查看手續費、利潤、利潤率與損益平衡價格。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入<strong>商品價格</strong>與向顧客<strong>收取的運費</strong>。</li>
    <li>輸入<strong>你的成本</strong>，包含商品、包裝與郵資。</li>
    <li>在<strong>設定</strong>中選擇你的<strong>方案</strong>，並在<strong>付款方式</strong>中選擇顧客的付款方式。</li>
    <li>查看計算結果，結果會隨著你輸入即時更新。</li>
</ol>

<h2>Shopify 手續費一覽（美國，線上訂單）</h2>
<table>
    <thead>
        <tr><th>方案</th><th>Shopify Payments</th><th>第三方交易手續費</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2.9% + 0.30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2.7% + 0.30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2.5% + 0.30</td><td>0.6%</td></tr>
    </tbody>
</table>
<p>若使用 PayPal，除了第三方交易手續費之外，還會加收 PayPal 本身的手續費 3.49% + 0.49。此處不包含你的每月方案費用、應用程式費用與實體店面費率。</p>

<h2>計算範例</h2>
<p>一間使用 Basic 方案與 Shopify Payments 的商店，以 40.00 售出一件商品，並提供免運。這件商品的成本為 15.00。信用卡手續費為 1.46，因此利潤為 23.54。</p>
<x-calculator-example :tool="$tool" />

<h2>讓每筆銷售多留一些利潤的小撇步</h2>
<ul>
    <li>使用 Shopify Payments 可以完全免除第三方交易手續費。</li>
    <li>較高的方案費率較低，但要等到銷售額足以支應較高的月費時才划算。</li>
    <li>將你的每月方案費用除以訂單數，就能算出每筆訂單分攤的方案成本。</li>
</ul>
