{{-- markdown-table-generator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>스프레드시트로 마크다운 표 만들기</h2>
<p>마크다운 표를 손으로 작성하면 느리고 실수하기 쉽습니다. 엑셀이나 구글 시트에서 셀을 복사해 여기에 붙여넣으면, 일반 텍스트로도 정렬되고 GitHub에서도 제대로 표시되는 표를 얻을 수 있습니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>스프레드시트 셀이나 CSV를 붙여넣을 수 있습니다.</li>
    <li>일반 텍스트로도 읽기 쉽도록 열의 빈칸을 채워 맞춥니다.</li>
    <li>열을 왼쪽, 가운데 또는 오른쪽으로 정렬할 수 있습니다.</li>
    <li>셀 안의 <code>|</code> 문자를 이스케이프합니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>스프레드시트에서 셀을 복사해 입력 영역에 붙여넣으세요.</li>
    <li>정렬 방식과 첫 번째 행을 머리글로 사용할지 선택하세요.</li>
    <li>생성된 마크다운을 README, 이슈 또는 메모에 복사하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
