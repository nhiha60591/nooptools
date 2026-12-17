{{-- excel-to-html page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>스프레드시트 셀을 HTML 표로 바꾸기</h2>
<p>Excel, Google 스프레드시트 또는 Numbers에서 범위를 복사해 여기에 붙여 넣으세요. 웹 페이지, 이메일 또는 CMS에 바로 넣을 수 있는 깔끔한 HTML 표를 미리보기와 함께 받을 수 있습니다.</p>

<h2>이 변환기로 무엇을 할 수 있나요?</h2>
<ul>
    <li>스프레드시트에서 셀을 바로 붙여 넣거나(탭으로 구분된 데이터) CSV를 사용할 수 있습니다.</li>
    <li>첫 번째 행을 <code>&lt;th&gt;</code> 셀로 된 머리글로 사용하거나, 끌 수 있습니다.</li>
    <li>셀 안의 줄바꿈은 <code>&lt;br&gt;</code>로 유지됩니다.</li>
    <li>안전한 결과물을 제공합니다. 특수 문자는 이스케이프 처리됩니다.</li>
</ul>

<h2>Excel을 HTML로 변환하는 방법</h2>
<ol>
    <li>스프레드시트에서 셀을 선택하고 복사합니다.</li>
    <li>입력 영역에 붙여 넣습니다.</li>
    <li>첫 번째 행을 머리글로 사용할지 선택합니다.</li>
    <li>HTML을 복사하거나 파일로 다운로드합니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
