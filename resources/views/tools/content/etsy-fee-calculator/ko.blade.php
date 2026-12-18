{{-- etsy-fee-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Etsy 판매마다 내게 남는 금액 확인하기</h2>
<p>Etsy는 주문마다 여러 가지 소액 수수료를 떼며, 이 수수료는 금방 불어납니다. 상품 하나만 입력하면 계산기가 모든 수수료와 수익, 마진, 비용을 충당할 수 있는 최저 가격을 보여줍니다.</p>

<h2>사용 방법</h2>
<ol>
    <li>구매자가 상품에 대해 지불하는 <strong>상품 가격</strong>을 입력하세요.</li>
    <li>구매자에게 <strong>청구한 배송비</strong>를 입력하세요. 무료 배송이면 0을 입력하세요.</li>
    <li><strong>내 비용</strong>을 입력하세요. 재료비, 포장비, 내가 부담하는 우송료가 해당합니다.</li>
    <li><strong>설정</strong>에서 <strong>상점 국가</strong>와 판매가 <strong>Offsite Ads</strong>를 통해 이루어졌는지 선택하세요.</li>
    <li>수익, 마진, 수수료, 손익분기 가격을 확인하세요. 입력하는 동안 바로 업데이트됩니다.</li>
</ol>

<h2>Etsy 수수료 한눈에 보기</h2>
<table>
    <thead>
        <tr><th>수수료</th><th>요율</th><th>부과 대상</th></tr>
    </thead>
    <tbody>
        <tr><td>등록 수수료</td><td>0.20 USD</td><td>판매된 상품마다</td></tr>
        <tr><td>거래 수수료</td><td>6.5%</td><td>상품 가격 + 배송비</td></tr>
        <tr><td>결제 처리 수수료 (미국, 캐나다, 호주)</td><td>3% + 0.25</td><td>주문 총액</td></tr>
        <tr><td>결제 처리 수수료 (영국)</td><td>4% + 0.20</td><td>주문 총액</td></tr>
        <tr><td>결제 처리 수수료 (EU)</td><td>4% + 0.30</td><td>주문 총액</td></tr>
        <tr><td>Offsite Ads</td><td>15%, 연 매출 10,000 USD 초과 상점은 12%</td><td>광고를 통한 주문, 주문당 최대 100</td></tr>
    </tbody>
</table>
<p>규제 운영 수수료, 환전 수수료, 판매세는 포함되지 않습니다.</p>

<h2>계산 예시</h2>
<p>미국 상점에서 상품을 25.00에 판매하고 배송비로 5.00을 청구합니다. 재료비, 포장비, 우송료는 합계 12.00입니다. Etsy 수수료는 3.30으로 주문 금액의 약 11%이며, 수익은 14.70입니다.</p>
<x-calculator-example :tool="$tool" />

<h2>판매마다 더 많이 남기는 팁</h2>
<ul>
    <li>Etsy는 배송비에도 수수료를 부과하므로, 실제 우송료를 <strong>내 비용</strong>에 포함하세요.</li>
    <li>가격을 정하기 전에 Offsite Ads를 켠 상태의 마진도 확인하세요.</li>
    <li>손익분기 가격보다 낮게 책정하지 마세요. 팔 때마다 손해를 보게 됩니다.</li>
</ul>
