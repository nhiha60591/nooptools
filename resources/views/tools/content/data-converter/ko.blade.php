{{-- data-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML, CSV 사이의 변환</h2>
<p>스크립트를 작성하지 않고도 형식 사이에서 데이터를 옮길 수 있습니다. JSON API 응답을 설정 파일용 YAML로 바꾸거나, CSV 내보내기 파일을 앱에서 쓸 수 있는 JSON으로 바�you거나, XML 피드를 다루기 쉬운 JSON으로 바꿔 보세요.</p>

<h2>이 변환기로 할 수 있는 일</h2>
<ul>
    <li>JSON, YAML, XML, CSV 사이를 어느 방향으로든 변환할 수 있습니다.</li>
    <li>교환(Swap)을 클릭하면 출력값이 입력값이 되고 변환 방향이 반대로 바뀝니다.</li>
    <li>CSV와 XML의 숫자 및 참/거짓 값을 JSON과 YAML에서 실제 숫자와 불리언으로 가져옵니다.</li>
    <li>CSV 파일의 형식이 잘못되면 행 번호와 함께 명확한 오류를 보여 줍니다.</li>
    <li>올바른 확장자로 결과를 다운로드할 수 있습니다.</li>
</ul>

<h2>데이터를 변환하는 방법</h2>
<ol>
    <li>입력(Input) 영역에 데이터를 붙여 넣거나 파일 열기를 클릭하세요.</li>
    <li>원본(From)과 대상(To) 형식을 선택하세요.</li>
    <li>결과를 복사하거나 다운로드하세요.</li>
</ol>

<h2>어떤 형식을 써야 할까요?</h2>
<table>
    <thead><tr><th>형식</th><th>적합한 용도</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API와 웹 앱</td></tr>
        <tr><td>YAML</td><td>Docker Compose, Kubernetes, CI 파이프라인처럼 사람이 직접 편집하는 설정 파일</td></tr>
        <tr><td>XML</td><td>구형 API, 피드, 속성이 포함된 문서</td></tr>
        <tr><td>CSV</td><td>Excel, Google 스프레드시트 같은 스프레드시트용 표</td></tr>
    </tbody>
</table>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
