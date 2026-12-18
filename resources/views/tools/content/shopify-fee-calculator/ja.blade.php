{{-- shopify-fee-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>価格を決める前にShopifyの手数料を把握しましょう</h2>
<p>Shopifyの注文には、プランと決済プロバイダーに応じた決済手数料がかかります。注文を1件入力すると、手数料、利益、利益率、損益分岐価格を確認できます。</p>

<h2>使い方</h2>
<ol>
    <li>顧客に請求する<strong>商品価格</strong>と<strong>請求する送料</strong>を入力します。</li>
    <li>商品、梱包、配送にかかる<strong>コスト</strong>を入力します。</li>
    <li><strong>設定</strong>で<strong>プラン</strong>を選び、<strong>支払い</strong>で顧客の支払い方法を選びます。</li>
    <li>結果を確認します。入力するたびに更新されます。</li>
</ol>

<h2>Shopifyの手数料一覧(米国、オンライン注文)</h2>
<table>
    <thead>
        <tr><th>プラン</th><th>Shopifyペイメント</th><th>サードパーティ手数料</th></tr>
    </thead>
    <tbody>
        <tr><td>ベーシック</td><td>2.9% + 0.30</td><td>2%</td></tr>
        <tr><td>グロース</td><td>2.7% + 0.30</td><td>1%</td></tr>
        <tr><td>アドバンス</td><td>2.5% + 0.30</td><td>0.6%</td></tr>
    </tbody>
</table>
<p>PayPalを利用する場合は、サードパーティ手数料に加えてPayPal独自の手数料3.49% + 0.49がかかります。月額プラン料金、アプリ、店頭決済の料率は含まれていません。</p>

<h2>計算例</h2>
<p>ベーシックプランでShopifyペイメントを利用しているストアが、送料無料で商品を40.00で販売するとします。商品のコストは15.00です。カード手数料は1.46で、利益は23.54になります。</p>
<x-calculator-example :tool="$tool" />

<h2>1件ごとの手元の利益を増やすコツ</h2>
<ul>
    <li>Shopifyペイメントを使えば、サードパーティ手数料は一切かかりません。</li>
    <li>上位プランは料率が低くなりますが、売上が高い月額料金を上回って初めて元が取れます。</li>
    <li>月額プラン料金を注文数で割ると、1注文あたりの負担額がわかります。</li>
</ul>
