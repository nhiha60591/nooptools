{{-- vat-calculator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>加上 VAT 或扣除 VAT</h2>
<p>可依未稅價格開立發票，也能算出收據中含了多少稅額。同樣的算法也適用於 GST 和其他按價格百分比計算的銷售稅。</p>

<h2>計算公式</h2>
<table>
    <thead>
        <tr><th>已知</th><th>想求</th><th>公式</th></tr>
    </thead>
    <tbody>
        <tr><td>未稅價格</td><td>含稅價格</td><td>未稅價格 × (1 + 稅率 ÷ 100)</td></tr>
        <tr><td>含稅價格</td><td>未稅價格</td><td>含稅總額 ÷ (1 + 稅率 ÷ 100)</td></tr>
        <tr><td>含稅價格</td><td>VAT</td><td>含稅總額 − 未稅價格</td></tr>
    </tbody>
</table>

<h2>關於四捨五入</h2>
<p>VAT 會四捨五入到小數點後兩位。如果發票有很多品項，逐項四捨五入的合計，可能與最後才一次四捨五入的結果相差一、兩分錢。請依照你所在國家採用的規則處理。</p>
