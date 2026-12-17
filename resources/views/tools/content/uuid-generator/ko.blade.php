{{-- uuid-generator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUID와 ULID 생성하기</h2>
<p>데이터베이스 행, API 리소스, 파일, 테스트 데이터에 쓸 고유 ID를 만드세요. 한 번에 최대 500개까지 생성하고, 한 줄에 하나씩 목록으로 복사할 수 있습니다.</p>

<h2>이 생성기로 무엇을 할 수 있나요?</h2>
<ul>
    <li>무작위 UUID v4, 시간순으로 정렬되는 UUID v7 또는 ULID 값을 생성합니다.</li>
    <li>소문자 또는 대문자로 1개에서 500개까지 ID를 한 번에 만듭니다.</li>
    <li>브라우저의 보안 난수 생성기로 만든 ID를 받아볼 수 있습니다.</li>
</ul>

<h2>UUID 생성 방법</h2>
<ol>
    <li>유형과 필요한 개수를 선택합니다.</li>
    <li>생성을 클릭해 새 목록을 만듭니다.</li>
    <li>목록을 복사하거나 텍스트 파일로 다운로드합니다.</li>
</ol>

<h2>UUID v4, UUID v7 또는 ULID 중 무엇을 고를까요?</h2>
<table>
    <thead><tr><th>유형</th><th>예시</th><th>적합한 용도</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>순서가 중요하지 않은 일반적인 용도</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>데이터베이스 기본 키: 새 ID가 이전 ID 뒤에 정렬되어 인덱스 성능을 유지하는 데 도움이 됩니다</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>짧고 정렬 가능하며 읽기 쉽고 URL에 쓰기 좋은 ID</td></tr>
    </tbody>
</table>
