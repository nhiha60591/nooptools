{{-- latex-table-generator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>스프레드시트로 LaTeX 표 만들기</h2>
<p>LaTeX tabular를 손으로 작성하려면 앰퍼샌드(&amp;)를 세고 특수문자를 일일이 이스케이프해야 합니다. Excel, Google 스프레드시트 또는 CSV 파일에서 결과를 붙여넣으면 논문이나 학위논문에 바로 쓸 수 있는 표를 얻을 수 있습니다.</p>

<h2>이 도구로 할 수 있는 일</h2>
<ul>
    <li>완전한 <code>table</code> 및 <code>tabular</code> 환경을 만듭니다.</li>
    <li><code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> 등 특수문자를 이스케이프 처리합니다.</li>
    <li>머리글 행을 굵게 표시하고 테두리를 넣거나, 간결하게 유지할 수 있습니다.</li>
    <li>열을 왼쪽, 가운데 또는 오른쪽으로 정렬합니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>스프레드시트에서 셀을 복사해 입력 창에 붙여넣습니다.</li>
    <li>정렬, 머리글, 테두리를 선택합니다.</li>
    <li>LaTeX 코드를 문서에 복사한 뒤 캡션을 수정합니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
