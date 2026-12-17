{{-- area-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>넓이 단위 변환</h2>
<p>제곱피트로 표시된 아파트 매물과 제곱미터로 표시된 매물을 비교하거나, 땅이 몇 에이커인지 알아보세요.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>제곱밀리미터부터 제곱마일, 헥타르, 에이커까지 지원합니다.</li>
    <li>한 줄에 하나씩 입력하면 여러 값을 한 번에 변환할 수 있습니다.</li>
    <li><code>1 acre</code>처럼 숫자 뒤에 단위를 붙이면 그 줄만 해당 단위에서 변환합니다.</li>
    <li><em>모든 단위</em>를 선택하면 값을 모든 단위로 한꺼번에 볼 수 있습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>변환할 원래 단위와 결과 단위를 선택하세요.</li>
    <li>값을 한 줄에 하나씩 입력하세요.</li>
    <li>결과를 복사하거나, 바꾸기를 눌러 반대로 변환하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
