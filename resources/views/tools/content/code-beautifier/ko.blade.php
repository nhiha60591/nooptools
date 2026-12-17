{{-- code-beautifier page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML, CSS, JavaScript 코드 정리하기</h2>
<p>압축되었거나 어지러운 프런트엔드 코드를 보기 좋게 정리합니다. 이 뷰티파이어는 HTML, CSS, JavaScript의 들여쓰기를 다시 맞춰 주므로, 압축된 파일을 읽거나, 템플릿을 검토하거나, 커밋 전에 코드를 정리할 때 쓸 수 있습니다.</p>

<h2>이 뷰티파이어로 할 수 있는 일</h2>
<ul>
    <li>HTML, CSS 또는 JavaScript를 정리합니다. HTML 안의 인라인 <code>&lt;style&gt;</code> 및 <code>&lt;script&gt;</code> 블록도 포함됩니다.</li>
    <li>들여쓰기를 공백 2칸, 공백 4칸 또는 탭으로 설정할 수 있습니다.</li>
    <li>빈 줄을 유지합니다. 연속된 빈 줄은 최대 두 줄까지 남깁니다.</li>
    <li>결과를 알맞은 확장자로 다운로드합니다: <code>.html</code>, <code>.css</code> 또는 <code>.js</code>.</li>
</ul>

<h2>코드 정리 방법</h2>
<ol>
    <li>입력 창에 코드를 붙여 넣거나 파일 열기를 클릭합니다.</li>
    <li>언어와 들여쓰기 방식을 선택합니다.</li>
    <li>결과를 복사하거나 다운로드합니다.</li>
</ol>

<h2>알아두면 좋은 점</h2>
<p>코드 정리는 공백과 줄바꿈만 바꾸므로 코드는 이전과 똑같이 동작합니다. 변수 이름을 바꾸거나 난독화를 되돌리지는 않습니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
