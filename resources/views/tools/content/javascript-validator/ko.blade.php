{{-- javascript-validator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JavaScript 문법 검사하기</h2>
<p>괄호나 쉼표 하나가 빠져도 페이지 전체가 동작하지 않을 수 있습니다. 스크립트, 티켓에 붙여 넣은 코드 조각, 또는 JavaScript로 작성된 설정 파일을 붙여 넣으면 문법이 어긋난 정확한 위치를 찾아 드립니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>클래스, async/await, 옵셔널 체이닝, 모듈을 포함한 최신 JavaScript 문법을 검사합니다.</li>
    <li>모듈(import/export)을 자동으로 감지하거나 모듈 또는 스크립트를 직접 선택할 수 있습니다.</li>
    <li>오류가 있는 줄, 열 위치와 오류를 가리키는 표시를 보여 줍니다.</li>
    <li>안전하게 사용하세요. 코드는 구문만 분석하며 실행하지 않습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>입력 영역에 JavaScript 코드를 붙여 넣거나 <code>.js</code> 파일을 여세요.</li>
    <li>소스 유형을 자동으로 두거나 모듈 또는 스크립트 중 하나를 고르세요.</li>
    <li>보고된 줄을 수정한 뒤 다시 검사하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
