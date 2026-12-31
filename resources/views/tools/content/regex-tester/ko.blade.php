{{-- regex-tester page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>패턴을 사용하기 전에 먼저 테스트해 보세요</h2>
<p>정규 표현식과 텍스트를 입력하면 무엇과 일치하는지 바로 확인할 수 있습니다. 일치하는 항목은 모두 강조 표시되고, 위치와 그룹 정보와 함께 목록으로 표시됩니다.</p>

<h2>사용 방법</h2>
<ol>
    <li>슬래시 없이 패턴을 입력하고 필요한 플래그를 켜세요.</li>
    <li>검색할 텍스트를 붙여넣으세요.</li>
    <li>필요하면 <strong>바꿀 내용</strong>을 입력해 치환 후의 텍스트를 미리 볼 수 있습니다.</li>
</ol>

<h2>빠른 참조</h2>
<table>
    <thead>
        <tr><th>패턴</th><th>일치 대상</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>숫자 한 자리</td></tr>
        <tr><td><code>\w</code></td><td>a~z 알파벳, 숫자 또는 밑줄</td></tr>
        <tr><td><code>\s</code></td><td>공백, 탭 또는 줄바꿈</td></tr>
        <tr><td><code>.</code></td><td>줄바꿈을 제외한 모든 문자</td></tr>
        <tr><td><code>a*</code></td><td>0번 이상 반복</td></tr>
        <tr><td><code>a+</code></td><td>1번 이상 반복</td></tr>
        <tr><td><code>a?</code></td><td>0번 또는 1번</td></tr>
        <tr><td><code>[abc]</code></td><td>이 문자들 중 하나</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code>로 다시 사용할 수 있는 그룹</td></tr>
        <tr><td><code>^</code> 및 <code>$</code></td><td>텍스트의 시작과 끝, m 플래그를 사용하면 각 줄의 시작과 끝</td></tr>
    </tbody>
</table>
