{{-- qr-code-generator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>텍스트로 QR 코드 만들기</h2>
<p>QR 코드는 휴대폰 카메라로 읽을 수 있는 정사각형 바코드입니다. 스캔하면 웹사이트가 열리거나, 와이파이에 연결되거나, 연락처가 저장되거나, 메시지가 표시됩니다. 내용을 입력하거나 붙여넣으면 QR 코드가 바로 나타나며, 곧바로 다운로드할 수 있습니다.</p>
<p>이 코드는 정적 QR 코드입니다. 내용이 패턴 안에 그대로 저장되므로 만료되지 않고, 스캔 횟수 제한도 없으며, 추적 링크를 거치지 않습니다. 모든 작업은 브라우저에서 처리되므로 입력한 내용이 서버로 전송되지 않습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li>왼쪽에 링크를 붙여넣거나 텍스트를 입력하세요. 와이파이, 연락처 등은 아래 형식 중 하나를 사용하세요.</li>
    <li>인쇄나 디자인 도구에는 <strong>SVG</strong>를, 문서, 채팅, 웹사이트에는 <strong>PNG</strong>를 선택하세요.</li>
    <li><strong>크기(px)</strong>와 코드 주변의 <strong>여백</strong>을 설정하세요.</li>
    <li>스타일을 지정하세요. <strong>점</strong>, <strong>모서리</strong>, <strong>모서리 점</strong> 모양을 고르고, <strong>색상</strong>과 <strong>배경</strong>을 선택하고, 원하면 <strong>로고</strong>를 추가하세요.</li>
    <li><strong>다운로드</strong>를 클릭해 이미지를 저장하거나, <strong>복사</strong>를 클릭해 SVG 마크업 또는 PNG 데이터 URL을 복사하세요.</li>
    <li>인쇄하거나 공유하기 전에 휴대폰으로 코드를 스캔해 확인하세요.</li>
</ol>

<h2>QR 코드에 넣을 수 있는 내용</h2>
<p>휴대폰은 이러한 형식을 인식하여 네트워크 연결이나 전화 걸기 같은 알맞은 동작을 제안합니다.</p>
<table>
    <thead>
        <tr><th>유형</th><th>입력할 텍스트</th></tr>
    </thead>
    <tbody>
        <tr><td>웹사이트</td><td><code>https://example.com</code></td></tr>
        <tr><td>와이파이 네트워크</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>이메일</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>전화 걸기</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>문자 메시지</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>위치</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>연락처</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>일반 텍스트</td><td>모든 언어의 텍스트</td></tr>
    </tbody>
</table>
<p>와이파이의 경우 WPA 및 WPA2 네트워크에는 <code>T:WPA</code>, 구형 네트워크에는 <code>T:WEP</code>, 암호가 없는 공개 네트워크에는 <code>T:nopass</code>를 사용하세요. 네트워크 이름이나 비밀번호에 <code>;</code>, <code>,</code>, <code>:</code>, <code>\</code>가 있으면 그 앞에 백슬래시를 붙이세요.</p>

<h2>QR 코드 스타일 지정</h2>
<table>
    <thead>
        <tr><th>옵션</th><th>선택 항목</th></tr>
    </thead>
    <tbody>
        <tr><td>점</td><td>사각형, 둥근 모양(이웃한 점이 매끄러운 형태로 이어집니다) 또는 점(둥근 점)</td></tr>
        <tr><td>모서리</td><td>모서리에 있는 큰 사각형 3개의 모양: 사각형, 둥근 모양, 원형</td></tr>
        <tr><td>모서리 점</td><td>각 모서리 사각형 안쪽 점의 모양: 사각형, 둥근 모양, 원형</td></tr>
        <tr><td>투명 배경</td><td>배경을 비워 두므로 원하는 디자인 위에 코드를 올릴 수 있습니다</td></tr>
        <tr><td>로고</td><td>기기에 있는 이미지를 작은 받침 위에 가운데로 배치합니다. <strong>로고 크기(%)</strong>로 너비를 정합니다</td></tr>
    </tbody>
</table>
<p>로고를 추가하면 로고가 코드 일부를 가리더라도 읽을 수 있도록 항상 높은 오류 정정 수준이 사용됩니다. 로고는 브라우저에서만 읽으며 업로드되지 않습니다.</p>

<h2>오류 정정 수준</h2>
<p>QR 코드에는 복구용 데이터가 추가로 저장되어 있어, 코드 일부가 손상되거나 가려져도 읽을 수 있습니다. 수준이 높을수록 더 튼튼하지만 코드가 더 촘촘해집니다.</p>
<table>
    <thead>
        <tr><th>수준</th><th>복구 가능 범위</th><th>추천 용도</th></tr>
    </thead>
    <tbody>
        <tr><td>낮음</td><td>약 7%</td><td>화면에 표시하는 긴 텍스트</td></tr>
        <tr><td>중간</td><td>약 15%</td><td>대부분의 용도</td></tr>
        <tr><td>사분위</td><td>약 25%</td><td>마모될 수 있는 인쇄물</td></tr>
        <tr><td>높음</td><td>약 30%</td><td>작은 인쇄물, 거친 표면, 로고를 넣을 때</td></tr>
    </tbody>
</table>

<h2>항상 잘 스캔되는 코드를 만드는 팁</h2>
<ul>
    <li>대비를 강하게 유지하세요. 밝은 배경에 어두운 코드가 좋습니다. 색이 반전되었거나 옅은 코드는 많은 휴대폰에서 인식되지 않습니다.</li>
    <li>배경을 투명하게 할 때는 사진이나 어두운 색 위가 아니라 밝고 단순한 영역에 코드를 놓으세요.</li>
    <li>코드 주위에 최소 4모듈 이상의 여백을 두세요. 스캐너는 이 여백(콰이어트 존)으로 코드를 찾습니다.</li>
    <li>너비를 최소 2cm 이상으로 인쇄하고, 멀리서 스캔할 경우 더 크게 인쇄하세요.</li>
    <li>내용이 짧을수록 코드가 단순해집니다. 추적 매개변수가 붙은 긴 URL 대신 짧은 링크를 사용하세요.</li>
    <li>크게 인쇄할 때는 가장자리가 선명하게 유지되도록 SVG를 사용하세요.</li>
</ul>
