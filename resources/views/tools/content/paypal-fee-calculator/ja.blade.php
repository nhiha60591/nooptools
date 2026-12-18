{{-- paypal-fee-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal手数料を双方向で計算</h2>
<p>PayPalが決済から差し引く金額や、手数料を引いた後に全額を受け取るために請求すべき金額を確認できます。</p>

<h2>使い方</h2>
<ol>
    <li><strong>設定</strong>の<strong>モード</strong>で「金額に対する手数料」または「請求する金額」を選びます。</li>
    <li><strong>支払金額</strong>、または<strong>受け取りたい金額</strong>を入力します。</li>
    <li><strong>支払いの種類</strong>を選び、他の国からの支払いの場合は<strong>海外取引</strong>をオンにします。</li>
    <li>手数料と、受取額または請求すべき金額を確認します。</li>
</ol>

<h2>PayPal手数料の早見表(米国)</h2>
<table>
    <thead>
        <tr><th>支払いの種類</th><th>手数料</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPalチェックアウト</td><td>3.49% + 0.49</td></tr>
        <tr><td>カード決済</td><td>2.99% + 0.49</td></tr>
        <tr><td>商品・サービス</td><td>2.99%</td></tr>
        <tr><td>海外からの支払い</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>通貨換算手数料は含まれていません。</p>

<h2>計算例</h2>
<p>顧客がPayPalチェックアウトで100.00を支払うと、PayPalが3.98を差し引き、96.02があなたの口座に入金されます。100.00をそのまま受け取るには、代わりに104.12を請求してください。</p>
<x-calculator-example :tool="$tool" />
