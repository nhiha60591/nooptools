{{-- jwt-decoder page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JWT 디코딩하기</h2>
<p>JWT는 점(.)으로 구분된 세 부분으로 이루어진 Base64URL 문자열입니다. 헤더, 클레임이 담긴 페이로드, 서명이 그것입니다. 토큰을 붙여 넣으면 헤더와 페이로드를 보기 좋게 정리된 JSON으로 확인하고, 언제 만료되는지도 알 수 있습니다.</p>

<h2>이 JWT 디코더로 할 수 있는 일</h2>
<ul>
    <li>헤더(알고리즘과 토큰 유형)와 페이로드를 보기 좋게 정리된 JSON으로 읽습니다.</li>
    <li>발급 시각, 유효 시작 시각, 만료 시각을 읽기 쉬운 날짜로 확인하고, 만료됨 또는 아직 유효함 상태를 한눈에 봅니다.</li>
    <li>전체 <code>Authorization</code> 헤더를 붙여 넣어도 됩니다. <code>Bearer</code> 접두사는 자동으로 제거됩니다.</li>
</ul>

<h2>JWT 디코딩 방법</h2>
<ol>
    <li>입력 영역에 토큰을 붙여 넣거나 샘플을 클릭합니다.</li>
    <li>출력 영역에서 헤더, 페이로드, 시간 클레임을 확인합니다.</li>
</ol>

<h2>자주 쓰이는 JWT 클레임</h2>
<table>
    <thead><tr><th>클레임</th><th>의미</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>주체: 토큰이 누구에 관한 것인지(보통 사용자 ID)</td></tr>
        <tr><td><code>iss</code></td><td>발급자: 토큰을 만든 주체</td></tr>
        <tr><td><code>aud</code></td><td>수신자: 토큰이 누구를 위한 것인지</td></tr>
        <tr><td><code>iat</code></td><td>발급 시각: 토큰이 만들어진 시각</td></tr>
        <tr><td><code>nbf</code></td><td>유효 시작 시각: 이 시각 전에는 토큰이 유효하지 않음</td></tr>
        <tr><td><code>exp</code></td><td>만료 시각: 이 시각 이후에는 토큰이 유효하지 않음</td></tr>
    </tbody>
</table>
