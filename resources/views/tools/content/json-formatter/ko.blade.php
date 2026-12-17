{{-- json-formatter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON 포맷, 유효성 검사, 압축</h2>
<p>API 응답, 로그 한 줄, 설정 파일의 JSON을 붙여 넣으면 들여쓰기가 적용되어 읽기 쉬운 형태로 돌려드립니다. 포매터는 JSON이 올바른지 확인하고, 어디에서 문제가 생기는지도 알려 줍니다.</p>

<h2>이 JSON 포매터로 할 수 있는 일</h2>
<ul>
    <li>JSON을 공백 2칸, 공백 4칸 또는 탭으로 들여써서 보기 좋게 정리합니다.</li>
    <li>JSON을 한 줄로 압축해 요청과 저장 공간을 아낍니다.</li>
    <li>객체의 키를 알파벳 순으로 정렬해 두 문서를 더 쉽게 비교할 수 있습니다.</li>
    <li>문법 오류를 빠르게 찾을 수 있습니다. 메시지에 문제가 있는 줄과 열이 표시됩니다.</li>
    <li>컴퓨터에서 <code>.json</code> 파일을 열고 결과를 다운로드할 수 있습니다.</li>
</ul>

<h2>JSON 포맷하는 방법</h2>
<ol>
    <li>입력 영역에 JSON을 붙여 넣거나 파일 열기를 클릭합니다.</li>
    <li>포맷 또는 압축을 선택하고 원하는 들여쓰기 칸 수를 고릅니다.</li>
    <li>키를 알파벳 순으로 보고 싶다면 키 정렬을 켭니다.</li>
    <li>결과를 복사하거나 <code>.json</code> 파일로 다운로드합니다.</li>
</ol>

<h2>자주 발생하는 JSON 오류</h2>
<table>
    <thead><tr><th>오류</th><th>해결 방법</th></tr></thead>
    <tbody>
        <tr><td>끝에 붙은 쉼표: <code>[1, 2,]</code></td><td>마지막 항목 뒤의 쉼표를 지웁니다.</td></tr>
        <tr><td>작은따옴표: <code>{'a': 1}</code></td><td>키와 문자열에는 큰따옴표를 사용합니다.</td></tr>
        <tr><td>따옴표 없는 키: <code>{a: 1}</code></td><td>모든 키를 큰따옴표로 감쌉니다.</td></tr>
        <tr><td>주석: <code>// note</code></td><td>주석을 지웁니다. JSON은 주석을 허용하지 않습니다.</td></tr>
    </tbody>
</table>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
