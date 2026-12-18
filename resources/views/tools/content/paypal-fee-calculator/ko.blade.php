{{-- paypal-fee-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal 수수료를 양방향으로 계산하세요</h2>
<p>PayPal이 결제에서 가져가는 금액, 또는 수수료를 제하고 정확한 금액을 받으려면 얼마를 청구해야 하는지 확인하세요.</p>

<h2>사용 방법</h2>
<ol>
    <li><strong>설정</strong>에서 <strong>모드</strong>를 선택하세요: "금액 기준 수수료" 또는 "요청할 금액".</li>
    <li><strong>결제 금액</strong> 또는 <strong>받고 싶은 금액</strong>을 입력하세요.</li>
    <li><strong>결제 유형</strong>을 선택하고, 다른 나라에서 들어오는 결제라면 <strong>해외 결제</strong>를 켜세요.</li>
    <li>수수료와 수령액 또는 요청할 금액을 확인하세요.</li>
</ol>

<h2>PayPal 수수료 한눈에 보기 (미국)</h2>
<table>
    <thead>
        <tr><th>결제 유형</th><th>수수료</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal 체크아웃</td><td>3.49% + 0.49</td></tr>
        <tr><td>카드 결제</td><td>2.99% + 0.49</td></tr>
        <tr><td>상품 및 서비스</td><td>2.99%</td></tr>
        <tr><td>해외 결제</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>환전 수수료는 포함되어 있지 않습니다.</p>

<h2>계산 예시</h2>
<p>고객이 PayPal 체크아웃으로 100.00을 결제합니다. PayPal이 3.98을 가져가므로 계정에는 96.02가 들어옵니다. 100.00 전액을 받으려면 대신 104.12를 요청하세요.</p>
<x-calculator-example :tool="$tool" />
