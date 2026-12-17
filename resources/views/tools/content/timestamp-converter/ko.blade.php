{{-- timestamp-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix 타임스탬프와 날짜 변환하기</h2>
<p>Unix 타임스탬프는 1970년 1월 1일 00:00 UTC부터 흐른 초를 센 값입니다. 길이가 짧고 시간대 정보가 없어서 로그, 데이터베이스, API에서 널리 쓰입니다. 이 도구는 타임스탬프를 읽기 쉬운 날짜로, 날짜를 다시 타임스탬프로 변환합니다.</p>

<h2>이 변환기로 할 수 있는 일</h2>
<ul>
    <li><code>2026-01-31T09:00:00Z</code> 같은 날짜나 Unix 초, Unix 밀리초를 붙여넣으세요.</li>
    <li>초, 밀리초, ISO 8601, UTC, 내 시간대의 시각을 한 번에 확인하세요.</li>
    <li>그 시점이 얼마나 지났는지, 또는 얼마나 남았는지 확인하세요.</li>
</ul>

<h2>타임스탬프를 변환하는 방법</h2>
<ol>
    <li>입력 영역에 타임스탬프나 날짜를 붙여넣으세요. 샘플을 클릭하면 예시를 바로 써 볼 수 있습니다.</li>
    <li>출력 영역에서 각 형식을 확인하고, 필요한 형식을 복사하세요.</li>
</ol>

<h2>타임스탬프 형식</h2>
<table>
    <thead><tr><th>형식</th><th>예시</th><th>사용처</th></tr></thead>
    <tbody>
        <tr><td>Unix 초 (10자리)</td><td><code>1767225600</code></td><td>대부분의 데이터베이스, PHP, Python, JWT</td></tr>
        <tr><td>Unix 밀리초 (13자리)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API</td></tr>
    </tbody>
</table>
