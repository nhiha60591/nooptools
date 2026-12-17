{{-- json-multiline-string page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>여러 줄 텍스트를 JSON 안에 넣기</h2>
<p>템플릿, SQL 쿼리, 이메일 본문, 프롬프트는 JSON 값 안에 들어가야 할 때가 많습니다. JSON 문자열에는 줄바꿈을 그대로 쓸 수 없으므로 이스케이프해야 합니다. 텍스트를 붙여 넣으면 올바른 JSON 문자열을 얻을 수 있습니다.</p>

<h2>이 도구로 할 수 있는 작업</h2>
<ul>
    <li>줄바꿈, 탭, 따옴표, 백슬래시를 이스케이프합니다.</li>
    <li>결과를 큰따옴표로 감쌀지 선택할 수 있습니다.</li>
    <li>JSON 문자열을 읽기 쉬운 텍스트로 다시 변환합니다.</li>
    <li>모든 언어와 이모지를 그대로 유지합니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>입력 창에 텍스트를 붙여 넣습니다.</li>
    <li>인코딩 또는 디코딩을 선택합니다.</li>
    <li>결과를 복사해 JSON에 붙여 넣습니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
