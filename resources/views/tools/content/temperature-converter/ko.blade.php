{{-- temperature-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>온도 변환하기</h2>
<p>다른 나라의 날씨를 확인하거나, 외국 레시피에 맞춰 오븐 온도를 설정하거나, 과학 수업에서 켈빈 값이 필요할 때 사용하세요.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>섭씨, 화씨, 켈빈, 랭킨을 지원하며 음수 값도 변환할 수 있습니다.</li>
    <li>한 줄에 하나씩 입력하면 여러 값을 한 번에 변환합니다.</li>
    <li>숫자 뒤에 단위를 붙이면(예: <code>300 K</code>) 해당 줄을 그 단위에서 변환합니다.</li>
    <li><em>모든 단위</em>를 선택하면 하나의 값을 모든 단위로 한꺼번에 볼 수 있습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>변환할 원래 단위와 바꿀 단위를 선택하세요.</li>
    <li>값을 한 줄에 하나씩 입력하세요.</li>
    <li>결과를 복사하거나, 바꾸기를 사용해 다시 변환하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
