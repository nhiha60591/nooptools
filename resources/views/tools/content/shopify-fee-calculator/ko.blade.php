{{-- shopify-fee-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>가격을 정하기 전에 Shopify 수수료를 확인하세요</h2>
<p>Shopify의 모든 주문에는 요금제와 결제 서비스 제공업체에 따라 달라지는 결제 수수료가 부과됩니다. 주문 한 건을 입력하면 수수료, 수익, 마진율, 손익분기 가격을 확인할 수 있습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li>고객에게 청구한 <strong>상품 가격</strong>과 <strong>청구한 배송비</strong>를 입력하세요.</li>
    <li>상품, 포장, 배송에 들어간 <strong>내 비용</strong>을 입력하세요.</li>
    <li><strong>설정</strong>에서 <strong>요금제</strong>를 선택하고, <strong>결제</strong>에서 고객의 결제 방식을 선택하세요.</li>
    <li>결과를 확인하세요. 입력하는 대로 바로 업데이트됩니다.</li>
</ol>

<h2>Shopify 수수료 한눈에 보기 (미국, 온라인 주문)</h2>
<table>
    <thead>
        <tr><th>요금제</th><th>Shopify Payments</th><th>제3자 거래 수수료</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2.9% + 0.30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2.7% + 0.30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2.5% + 0.30</td><td>0.6%</td></tr>
    </tbody>
</table>
<p>PayPal을 사용하면 PayPal 자체 수수료 3.49% + 0.49가 제3자 거래 수수료에 추가됩니다. 월 요금제 가격, 앱 비용, 오프라인 결제 요율은 포함되어 있지 않습니다.</p>

<h2>계산 예시</h2>
<p>Basic 요금제에서 Shopify Payments를 사용하는 스토어가 무료 배송으로 상품을 40.00에 판매합니다. 상품 원가는 15.00입니다. 카드 수수료는 1.46이며, 수익은 23.54입니다.</p>
<x-calculator-example :tool="$tool" />

<h2>매출을 더 많이 남기는 팁</h2>
<ul>
    <li>Shopify Payments를 사용하면 제3자 거래 수수료가 전혀 부과되지 않습니다.</li>
    <li>상위 요금제는 수수료율이 더 낮지만, 매출이 더 높은 월 요금을 감당할 만큼 커야 이득입니다.</li>
    <li>월 요금제 가격을 주문 수로 나누면 주문당 요금제 비용을 알 수 있습니다.</li>
</ul>
