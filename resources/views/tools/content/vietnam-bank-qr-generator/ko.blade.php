{{-- vietqr-generator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR 코드로 은행 송금 받기</h2>
<p>VietQR은 NAPAS가 운영하는 베트남 은행 송금용 국가 표준 QR입니다. 결제하는 사람이 뱅킹 앱에서 QR 코드를 스캔하면 은행, 계좌번호, 예금주 이름이 자동으로 입력되어 있고, 확인만 하면 송금이 완료됩니다. 입력 실수가 없고 QR 코드 이용 수수료도 없습니다.</p>
<p>이 도구는 브라우저에서 VietQR 코드를 만듭니다. 계좌번호와 금액은 NoopTools 서버로 전송되지 않으며, 코드에는 유효 기간이 없습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li><strong>은행</strong>을 선택하고 <strong>계좌번호</strong>를 입력하세요.</li>
    <li><strong>유형</strong>을 선택하세요. 결제하는 사람이 금액을 입력하게 하려면 <strong>정적</strong>, 금액을 포함하려면 <strong>동적</strong>을 선택합니다.</li>
    <li>동적 QR 코드라면 <strong>금액(VND)</strong>을 입력하세요.</li>
    <li>필요하면 주문 번호나 청구서 번호 같은 <strong>거래 ID</strong>와 <strong>송금 메모</strong>를 추가하세요.</li>
    <li><strong>점</strong>과 <strong>모서리</strong> 스타일, <strong>색상</strong>, 이미지 <strong>형식</strong>을 고르세요.</li>
    <li><strong>다운로드</strong>를 클릭한 다음, 공유하기 전에 본인의 뱅킹 앱으로 코드를 스캔해 정보를 확인하세요.</li>
</ol>

<h2>정적 vs 동적, 무엇이 다를까요?</h2>
<table>
    <thead>
        <tr><th></th><th>정적</th><th>동적</th></tr>
    </thead>
    <tbody>
        <tr><td>포함 정보</td><td>은행과 계좌번호</td><td>은행, 계좌번호, 금액</td></tr>
        <tr><td>금액</td><td>결제하는 사람이 직접 입력</td><td>결제하는 사람에게 자동 입력</td></tr>
        <tr><td>추천 용도</td><td>매장 계산대 안내판, 노점, 팁 통</td><td>청구서, 온라인 주문, 월세, 공동 비용 정산</td></tr>
        <tr><td>재사용</td><td>한 번 인쇄해 모든 결제에 사용</td><td>금액마다 새 코드 생성</td></tr>
    </tbody>
</table>
<p>두 유형 모두 거래 ID와 송금 메모를 포함할 수 있습니다. 거래 ID는 메모 맨 앞에 추가되므로 은행 거래 내역에 표시되어 각 입금을 해당 주문과 쉽게 대조할 수 있습니다.</p>

<h2>VietQR 코드에 들어 있는 정보</h2>
<p>코드에는 전 세계 은행이 사용하는 EMVCo 형식의 텍스트가 담겨 있으며, 다음 항목으로 구성됩니다.</p>
<ul>
    <li>VietQR 방식 ID와 6자리 은행 식별 번호(BIN). 예를 들어 Vietcombank는 <code>970436</code>입니다.</li>
    <li>계좌번호와 계좌 송금용 서비스 코드.</li>
    <li>통화(베트남 동)와 국가(베트남).</li>
    <li>동적 코드의 경우 금액.</li>
    <li>추가한 경우 참조 필드의 거래 ID와 송금 메모.</li>
    <li>코드가 손상되거나 변경되었는지 뱅킹 앱이 확인할 수 있는 체크섬.</li>
</ul>

<h2>팁</h2>
<ul>
    <li>새로 만든 코드는 항상 먼저 본인의 뱅킹 앱으로 스캔해 표시되는 예금주 이름을 확인하세요.</li>
    <li>카드 번호가 아니라 뱅킹 앱에 표시된 계좌번호를 사용하세요.</li>
    <li>송금 메모는 짧게, 악센트 없이 작성하세요. 악센트는 자동으로 제거됩니다.</li>
    <li>계산대용 정적 코드를 인쇄할 때는 가로 길이를 3cm 이상으로 하고, 구겨지지 않게 깨끗하게 유지하세요.</li>
</ul>
