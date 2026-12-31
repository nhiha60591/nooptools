{{-- vat-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>VATの加算と除外</h2>
<p>税抜価格から請求書を作成したり、レシートに含まれる税額を求めたりできます。価格に対する割合で課される GST などの売上税でも、同じ計算が使えます。</p>

<h2>計算式</h2>
<table>
    <thead>
        <tr><th>わかっている金額</th><th>求めたい金額</th><th>計算式</th></tr>
    </thead>
    <tbody>
        <tr><td>VAT抜きの価格</td><td>VAT込みの価格</td><td>税抜価格 × (1 + 税率 ÷ 100)</td></tr>
        <tr><td>VAT込みの価格</td><td>VAT抜きの価格</td><td>税込合計 ÷ (1 + 税率 ÷ 100)</td></tr>
        <tr><td>VAT込みの価格</td><td>VAT</td><td>税込合計 − 税抜価格</td></tr>
    </tbody>
</table>

<h2>端数処理について</h2>
<p>VATは小数点以下2桁に丸められます。明細行の多い請求書では、行ごとに端数処理をした場合と、最後にまとめて1回だけ処理した場合とで、合計が1〜2セントずれることがあります。お住まいの国で定められているルールに従ってください。</p>
