{{-- css-validator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSS 오류를 검사하세요</h2>
<p>속성 이름의 오타나 잘못된 값이 있으면 브라우저가 해당 줄을 아무 알림 없이 건너뜁니다. 이 검사기는 문제마다 줄 번호와 함께 모두 보여 주므로, 실서비스에 반영되기 전에 고칠 수 있습니다.</p>

<h2>CSS 검사기는 무엇을 확인하나요?</h2>
<ul>
    <li><code>color</code> 대신 <code>colr</code>처럼 알 수 없는 속성.</li>
    <li><code>width: 10 px</code>처럼 잘못된 값, 또는 <code>margin</code>에 값이 너무 많은 경우.</li>
    <li>잘못된 선택자와 선택자가 없는 규칙.</li>
    <li>빠지거나 남는 중괄호, 그리고 알 수 없는 at-rule.</li>
    <li>최신 CSS: 사용자 정의 속성, 중첩, <code>@layer</code>, <code>@container</code> 등.</li>
</ul>

<h2>CSS 검사 방법</h2>
<ol>
    <li>입력 창에 스타일시트를 붙여 넣거나 <code>.css</code> 파일을 여세요.</li>
    <li>결과 보고서를 읽으세요. 문제마다 줄 번호가 표시됩니다.</li>
    <li>편집기에서 해당 줄을 고친 뒤 다시 붙여 넣어 확인하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
