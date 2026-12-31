{{-- code-minifier page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>더 작은 파일, 더 빠른 페이지</h2>
<p>주석과 들여쓰기는 사람이 코드를 읽을 때는 도움이 되지만 브라우저에는 필요하지 않습니다. 이를 제거하면 파일 크기가 줄어들어 내려받을 용량도 작아집니다.</p>

<h2>코드 압축 방법</h2>
<ol>
    <li>HTML, CSS, JavaScript 중에서 선택하세요.</li>
    <li>코드를 붙여넣거나 파일을 여세요.</li>
    <li>결과를 복사하거나 다운로드하세요. 각 창 아래에 파일 크기가 표시됩니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />

<h2>유지되는 항목</h2>
<ul>
    <li>공백이 그대로 보이는 <code>&lt;pre&gt;</code> 및 <code>&lt;textarea&gt;</code> 안의 텍스트</li>
    <li><code>/*!</code>로 시작하는 라이선스 주석</li>
    <li>HTML 페이지 안의 스타일과 스크립트(함께 압축됩니다)</li>
</ul>
