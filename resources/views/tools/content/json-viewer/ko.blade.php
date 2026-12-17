{{-- json-viewer page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>트리로 JSON 살펴보기</h2>
<p>길게 이어진 API 응답이나 설정 파일은 원문 텍스트로 읽기 어렵습니다. 여기에 붙여 넣으면 데이터를 트리로 둘러볼 수 있습니다. 필요한 부분만 펼쳐 보고, 키나 값을 검색하며, 원하는 필드의 정확한 경로를 복사하세요.</p>

<h2>이 JSON 뷰어로 무엇을 할 수 있나요?</h2>
<ul>
    <li>객체와 배열을 열고 닫거나, 모든 항목을 한 번에 펼치고 접을 수 있습니다.</li>
    <li>각 객체와 배열에 항목이 몇 개 있는지 <code>{4}</code>나 <code>[3]</code>처럼 확인할 수 있습니다.</li>
    <li>키와 값을 검색할 수 있습니다. 일치하는 항목은 강조 표시되고, 트리가 열려 그 항목을 보여 줍니다.</li>
    <li>행을 클릭하면 <code>$.employees.employee[0].firstName</code>과 같은 경로를 바로 코드에 쓸 수 있는 형태로 얻을 수 있습니다.</li>
    <li>문자열 값에 들어 있는 링크를 한 번의 클릭으로 열 수 있습니다.</li>
    <li>정렬한 키를 포함해 보기 좋게 정리된 JSON을 복사하거나 내려받을 수 있습니다.</li>
</ul>

<h2>JSON 보는 방법</h2>
<ol>
    <li>입력 창에 JSON을 붙여 넣거나 파일 열기를 클릭하세요.</li>
    <li>오른쪽의 트리를 살펴보세요. 화살표를 클릭하면 노드를 열거나 닫을 수 있습니다.</li>
    <li>검색 상자에 입력해 키나 값을 찾으세요.</li>
    <li>행을 클릭한 뒤 경로 복사를 사용하면 문서에서 그 값이 있는 위치를 복사할 수 있습니다.</li>
</ol>

<h2>트리 읽는 법</h2>
<table>
    <thead><tr><th>표시 형식</th><th>의미</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>키가 3개인 객체입니다.</td></tr>
        <tr><td><code>tags [2]</code></td><td>항목이 2개인 배열입니다. 항목 번호는 0부터 시작합니다.</td></tr>
        <tr><td><code>"text"</code></td><td>문자열입니다.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>각각 숫자, 불리언, 빈 값입니다.</td></tr>
    </tbody>
</table>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
