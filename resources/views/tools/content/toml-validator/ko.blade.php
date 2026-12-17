{{-- toml-validator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML 파일 문법 검사</h2>
<p>TOML은 Cargo, pyproject.toml, Hugo 등 여러 도구의 설정 형식입니다. 따옴표 하나가 빠지거나 키가 중복되면 빌드가 멈출 수 있습니다. 파일을 여기에 붙여 넣으면 문제를 빠르게 찾을 수 있습니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>TOML 1.0 기준으로 문법을 검사합니다.</li>
    <li>첫 번째 오류의 정확한 줄과 열 위치를 보여 줍니다.</li>
    <li>중복된 키, 잘못된 날짜, 닫히지 않은 문자열이나 배열을 찾아냅니다.</li>
    <li>파일이 올바르면 테이블과 키의 개수를 보여 줍니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>입력 창에 TOML을 붙여 넣거나 <code>.toml</code> 파일을 엽니다.</li>
    <li>결과를 확인합니다. 올바른 TOML이면 그렇게 표시되고, 오류가 있으면 해당 줄과 열이 함께 표시됩니다.</li>
    <li>해당 줄을 수정한 뒤 다시 검사합니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
