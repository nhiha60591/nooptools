{{-- cron-explainer page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cron 스케줄을 한눈에 읽기</h2>
<p>crontab의 한 줄을 명령어와 함께 또는 명령어 없이 붙여넣으세요. 각 필드의 의미와 다음 5번의 실행 시각을 확인할 수 있습니다. 여러 줄을 추가하면 여러 스케줄을 한 번에 확인할 수 있습니다.</p>

<h2>자주 쓰는 스케줄</h2>
<table>
    <thead>
        <tr><th>스케줄</th><th>실행 시점</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>5분마다</td></tr>
        <tr><td><code>0 * * * *</code></td><td>매시간 정각</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>월요일부터 금요일까지 8시 30분</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>매월 1일 자정</td></tr>
        <tr><td><code>@weekly</code></td><td>매주 일요일 자정</td></tr>
    </tbody>
</table>

<h2>서버 시간대 확인하기</h2>
<p>여기에 표시되는 실행 시각은 내 시간대를 기준으로 합니다. 반면 cron은 서버의 시간대를 사용하며, 서버는 대개 UTC이므로 작업이 내 시간대와 다른 시각에 실행될 수 있습니다.</p>
